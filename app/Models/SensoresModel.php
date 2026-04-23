<?php

namespace App\Models;

use CodeIgniter\Model;
use Throwable;

class SensoresModel extends Model
{
    protected $table = 'sensor_temperatura';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['dispositivo', 'temperatura', 'humedad'];

    private ?string $testDatabasePath = null;

    public function __construct()
    {
        parent::__construct();

        $candidatePath = WRITEPATH . 'database' . DIRECTORY_SEPARATOR . 'test.sqlite3';
        if (is_file($candidatePath)) {
            $this->testDatabasePath = $candidatePath;
        }
    }

    public function latestTemperaturaRow(): ?array
    {
        if ($this->testDatabasePath !== null) {
            $database = new \SQLite3($this->testDatabasePath);
            $result = $database->query('SELECT * FROM sensor_temperatura ORDER BY fecha_senso DESC LIMIT 1;');

            if ($result === false) {
                return null;
            }

            $row = $result->fetchArray(SQLITE3_ASSOC);
            $database->close();

            return $row === false ? null : $row;
        }

        try {
            return $this->db->table('sensor_temperatura')
                ->orderBy('fecha_senso', 'DESC')
                ->limit(1)
                ->get()
                ->getRowArray();
        } catch (Throwable $e) {
            log_message('error', 'Temperature query failed: {message}', ['message' => $e->getMessage()]);

            return null;
        }
    }

    public function latestStatus(string $table): ?int
    {
        if ($this->testDatabasePath !== null) {
            $database = new \SQLite3($this->testDatabasePath);
            $result = $database->query(sprintf('SELECT * FROM %s ORDER BY fecha_senso DESC LIMIT 1;', $table));

            if ($result === false) {
                return null;
            }

            $row = $result->fetchArray(SQLITE3_ASSOC);
            $database->close();

            if ($row === false || ! array_key_exists('status', $row)) {
                return null;
            }

            return (int) $row['status'];
        }

        try {
            $row = $this->db->table($table)
                ->orderBy('fecha_senso', 'DESC')
                ->limit(1)
                ->get()
                ->getRowArray();

            if ($row === null || ! array_key_exists('status', $row)) {
                return null;
            }

            return (int) $row['status'];
        } catch (Throwable $e) {
            log_message('error', 'Status query failed for {table}: {message}', [
                'table' => $table,
                'message' => $e->getMessage(),
            ]);

            return null;
        }
    }

    public function insertTemperaturaReading(string $device, string $temperature, string $humidity): bool
    {
        if ($this->testDatabasePath !== null) {
            $database = new \SQLite3($this->testDatabasePath);
            $statement = $database->prepare('INSERT INTO sensor_temperatura (dispositivo, temperatura, humedad) VALUES (:device, :temperature, :humidity)');
            $statement->bindValue(':device', $device, SQLITE3_TEXT);
            $statement->bindValue(':temperature', $temperature, SQLITE3_TEXT);
            $statement->bindValue(':humidity', $humidity, SQLITE3_TEXT);
            $result = $statement->execute();
            $database->close();

            return $result !== false;
        }

        return (bool) $this->db->table('sensor_temperatura')->insert([
            'dispositivo' => $device,
            'temperatura' => $temperature,
            'humedad' => $humidity,
        ]);
    }
}