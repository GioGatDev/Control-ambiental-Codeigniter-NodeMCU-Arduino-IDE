#!/usr/bin/env bash
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
PORT="${PORT:-8124}"
HOST="${HOST:-127.0.0.1}"
DB_PATH="$ROOT_DIR/writable/database/test.sqlite3"
LOG_FILE="${LOG_FILE:-/tmp/ci4_testdb_validate.log}"

if [[ ! -f "$DB_PATH" ]]; then
  php -r '
    $dbPath = $argv[1];
    if (file_exists($dbPath)) { unlink($dbPath); }
    $db = new SQLite3($dbPath);
    $db->exec("PRAGMA foreign_keys = ON;");
    $db->exec("CREATE TABLE sensor_temperatura (id INTEGER PRIMARY KEY AUTOINCREMENT, dispositivo TEXT NOT NULL, temperatura TEXT NOT NULL, humedad TEXT NOT NULL, fecha_senso TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP);");
    $db->exec("CREATE TABLE sensor_gas (id INTEGER PRIMARY KEY AUTOINCREMENT, status INTEGER NOT NULL, fecha_senso TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP);");
    $db->exec("CREATE TABLE sensor_fuego (id INTEGER PRIMARY KEY AUTOINCREMENT, status INTEGER NOT NULL, fecha_senso TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP);");
    $db->exec("CREATE TABLE sensor_luz (id INTEGER PRIMARY KEY AUTOINCREMENT, status INTEGER NOT NULL, fecha_senso TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP);");
    $db->exec("INSERT INTO sensor_temperatura (dispositivo, temperatura, humedad) VALUES (\"test-chip\", \"24.6\", \"51\");");
    $db->exec("INSERT INTO sensor_gas (status) VALUES (0);");
    $db->exec("INSERT INTO sensor_fuego (status) VALUES (0);");
    $db->exec("INSERT INTO sensor_luz (status) VALUES (1);");
  ' "$DB_PATH"
fi

CI_TEST_DB=1 php "$ROOT_DIR/spark" serve --host "$HOST" --port "$PORT" > "$LOG_FILE" 2>&1 &
SERVER_PID=$!
trap 'kill "$SERVER_PID" >/dev/null 2>&1 || true' EXIT

for _ in {1..20}; do
  if curl -s "http://$HOST:$PORT/" >/dev/null; then
    break
  fi
  sleep 1
done

printf 'ROOT: '
curl -s "http://$HOST:$PORT/" | head -n 1
printf '\nTEMP: '
curl -s "http://$HOST:$PORT/sensores/temp" | head -n 1
printf '\nGAS: '
curl -s "http://$HOST:$PORT/sensores/gas" | head -n 1
printf '\nPOST: '
curl -s -X POST -d 'chipid=abc&temperatura=25&humedad=50' "http://$HOST:$PORT/datos/enviardatos.php" | head -n 1
printf '\nTEMP_AFTER_POST: '
curl -s "http://$HOST:$PORT/sensores/temp" | head -n 1
printf '\nLOG: %s\n' "$LOG_FILE"
