<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($pageTitle ?? 'Control Ambiental NodeMCU') ?></title>
    <link href="<?= base_url('css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('font-awesome/css/font-awesome.css') ?>" rel="stylesheet">
    <link href="<?= base_url('css/animate.css') ?>" rel="stylesheet">
    <link href="<?= base_url('css/style.css') ?>" rel="stylesheet">
    <style>
        :root {
            --bg-start: #f3f7ff;
            --bg-end: #eefbf4;
            --surface: rgba(255, 255, 255, 0.84);
            --surface-strong: #ffffff;
            --text-main: #10233d;
            --text-soft: #5c6b80;
            --border: rgba(15, 23, 42, 0.08);
            --shadow: 0 18px 40px rgba(15, 23, 42, 0.10);
            --accent: #0f766e;
        }

        body {
            min-height: 100vh;
            color: var(--text-main);
            background:
                radial-gradient(circle at top left, rgba(15, 118, 110, 0.12), transparent 35%),
                radial-gradient(circle at top right, rgba(37, 99, 235, 0.10), transparent 30%),
                linear-gradient(135deg, var(--bg-start) 0%, #f8fbff 42%, var(--bg-end) 100%);
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            pointer-events: none;
            background-image: linear-gradient(rgba(255,255,255,0.36) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.36) 1px, transparent 1px);
            background-size: 28px 28px;
            mask-image: linear-gradient(to bottom, rgba(0,0,0,0.9), rgba(0,0,0,0.55));
            opacity: 0.35;
        }

        .dashboard-shell {
            position: relative;
            z-index: 1;
            padding: 28px 0 40px;
        }

        .hero-panel {
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #0f172a 0%, #0f3d4d 55%, #115e59 100%);
            color: #fff;
            border-radius: 28px;
            padding: 28px;
            box-shadow: var(--shadow);
            border: 1px solid rgba(255, 255, 255, 0.14);
            isolation: isolate;
        }

        .hero-panel::after {
            content: '';
            position: absolute;
            right: -48px;
            top: -48px;
            width: 180px;
            height: 180px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255,255,255,0.24) 0%, rgba(255,255,255,0) 72%);
        }

        .hero-kicker {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.12);
            color: rgba(255, 255, 255, 0.84);
            font-size: 0.85rem;
            letter-spacing: 0.02em;
            text-transform: uppercase;
        }

        .hero-title {
            margin: 14px 0 10px;
            font-size: clamp(2rem, 3vw, 3.2rem);
            font-weight: 700;
            line-height: 1.05;
        }

        .hero-copy {
            margin: 0;
            max-width: 56rem;
            color: rgba(255, 255, 255, 0.82);
            font-size: 1.02rem;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 22px;
        }

        .hero-stat {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-top: 18px;
            padding: 10px 14px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: rgba(255, 255, 255, 0.9);
        }

        .stat-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #4ade80;
            box-shadow: 0 0 0 6px rgba(74, 222, 128, 0.14);
        }

        .sensor-grid {
            margin-top: 24px;
        }

        .sensor-card {
            min-height: 184px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 22px;
            box-shadow: var(--shadow);
            backdrop-filter: blur(16px);
            transition: transform 180ms ease, box-shadow 180ms ease, border-color 180ms ease;
            overflow: hidden;
        }

        .sensor-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 24px 48px rgba(15, 23, 42, 0.14);
            border-color: rgba(15, 118, 110, 0.18);
        }

        .sensor-card .card-body {
            padding: 22px;
        }

        .sensor-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 16px;
        }

        .sensor-label {
            margin: 0;
            font-size: 0.82rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--text-soft);
        }

        .sensor-name {
            margin: 4px 0 0;
            font-size: 1.18rem;
            font-weight: 700;
            color: var(--text-main);
        }

        .sensor-badge {
            border-radius: 999px;
            padding: 0.45rem 0.75rem;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.02em;
            text-transform: uppercase;
        }

        .sensor-value {
            font-size: clamp(1.5rem, 2.2vw, 2.4rem);
            line-height: 1.08;
            font-weight: 700;
            color: var(--text-main);
            min-height: 2.6rem;
        }

        .sensor-subtle {
            margin-top: 10px;
            color: var(--text-soft);
            font-size: 0.95rem;
        }

        .header-band {
            background: transparent;
            color: inherit;
            border-radius: 0;
        }

        .btn-hero {
            border-radius: 999px;
            padding: 0.8rem 1.15rem;
            font-weight: 700;
            box-shadow: 0 12px 22px rgba(15, 118, 110, 0.22);
        }

        .btn-ghost {
            border-radius: 999px;
            padding: 0.8rem 1.15rem;
            font-weight: 700;
            border-color: rgba(255, 255, 255, 0.24);
            color: #fff;
            background: rgba(255, 255, 255, 0.08);
        }

        .btn-ghost:hover,
        .btn-ghost:focus,
        .btn-ghost:active {
            color: #fff;
            background: rgba(255, 255, 255, 0.16);
            border-color: rgba(255, 255, 255, 0.34);
        }

        .status-accent {
            background: linear-gradient(135deg, rgba(15, 118, 110, 0.08), rgba(37, 99, 235, 0.08));
            border-radius: 18px;
            padding: 14px;
        }

        @media (max-width: 767.98px) {
            .dashboard-shell {
                padding-top: 16px;
            }

            .hero-panel {
                padding: 22px;
                border-radius: 22px;
            }

            .sensor-card {
                min-height: auto;
            }
        }
    </style>
</head>
<body>
<div class="container dashboard-shell">
    <div class="hero-panel mb-4 animated fadeInUp">
        <div class="d-flex flex-column flex-xl-row justify-content-between gap-4 align-items-xl-end">
            <div>
                <span class="hero-kicker"><i class="fa fa-leaf"></i> Control ambiental</span>
                <h1 class="hero-title"><?= esc($pageTitle ?? 'Control Ambiental NodeMCU') ?></h1>
                <p class="hero-copy">Monitoreo visual de temperatura, humedad, gas, fuego y luz con actualización automática. Esta vista está preparada para funcionar con la base de pruebas y con tu base real cuando la conectes.</p>
                <div class="hero-actions">
                    <a class="btn btn-success btn-hero" href="<?= base_url('proyectos') ?>">Ver proyectos</a>
                    <a class="btn btn-ghost" href="<?= base_url('sensores/temp') ?>">Ver sensor de temperatura</a>
                </div>
                <div class="hero-stat">
                    <span class="stat-dot"></span>
                    <span>Actualización automática cada 2 segundos</span>
                </div>
            </div>
            <div class="status-accent text-white">
                <div class="small text-uppercase mb-1" style="letter-spacing: .08em; opacity: .75;">Estado general</div>
                <div class="h4 mb-1 text-white">Sistema en línea</div>
                <div class="text-white-50">Las lecturas se muestran en tiempo real desde la base de prueba o la BD configurada.</div>
            </div>
        </div>
    </div>

    <div class="row g-4 sensor-grid">
        <div class="col-md-6">
            <div class="card sensor-card shadow-sm">
                <div class="card-body">
                    <div class="sensor-head">
                        <div>
                            <p class="sensor-label">Lectura principal</p>
                            <h2 class="sensor-name">Temperatura</h2>
                        </div>
                        <span class="sensor-badge bg-success text-white">ºC</span>
                    </div>
                    <div id="sensor-temp" class="sensor-value">Cargando...</div>
                    <div class="sensor-subtle">Valor actual reportado por el nodo.</div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card sensor-card shadow-sm">
                <div class="card-body">
                    <div class="sensor-head">
                        <div>
                            <p class="sensor-label">Lectura principal</p>
                            <h2 class="sensor-name">Humedad</h2>
                        </div>
                        <span class="sensor-badge bg-info text-white">%</span>
                    </div>
                    <div id="sensor-hum" class="sensor-value">Cargando...</div>
                    <div class="sensor-subtle">Nivel de humedad ambiental capturado por el sistema.</div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card sensor-card shadow-sm">
                <div class="card-body">
                    <div class="sensor-head">
                        <div>
                            <p class="sensor-label">Alerta</p>
                            <h2 class="sensor-name">Gas</h2>
                        </div>
                        <span class="sensor-badge bg-primary text-white">!</span>
                    </div>
                    <div id="sensor-gas" class="sensor-value">Cargando...</div>
                    <div class="sensor-subtle">Indica presencia o ausencia de gas.</div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card sensor-card shadow-sm">
                <div class="card-body">
                    <div class="sensor-head">
                        <div>
                            <p class="sensor-label">Alerta</p>
                            <h2 class="sensor-name">Fuego</h2>
                        </div>
                        <span class="sensor-badge bg-danger text-white">!</span>
                    </div>
                    <div id="sensor-fuego" class="sensor-value">Cargando...</div>
                    <div class="sensor-subtle">Estado de detección de incendio o calor extremo.</div>
                </div>
            </div>
        </div>
        <div class="col-md-12">
            <div class="card sensor-card shadow-sm">
                <div class="card-body">
                    <div class="sensor-head">
                        <div>
                            <p class="sensor-label">Estado</p>
                            <h2 class="sensor-name">Luz de jardín</h2>
                        </div>
                        <span class="sensor-badge bg-secondary text-white">*</span>
                    </div>
                    <div id="sensor-luz" class="sensor-value">Cargando...</div>
                    <div class="sensor-subtle">Estado de encendido o apagado de la iluminación.</div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="<?= base_url('js/bootstrap.min.js') ?>"></script>
<script>
(function () {
    const endpoints = {
        'sensor-temp': '<?= base_url('sensores/temp') ?>',
        'sensor-hum': '<?= base_url('sensores/hum') ?>',
        'sensor-gas': '<?= base_url('sensores/gas') ?>',
        'sensor-fuego': '<?= base_url('sensores/fuego') ?>',
        'sensor-luz': '<?= base_url('sensores/luz') ?>',
    };

    async function refreshSensors() {
        for (const [targetId, url] of Object.entries(endpoints)) {
            const target = document.getElementById(targetId);
            try {
                const response = await fetch(url, { cache: 'no-store' });
                target.innerHTML = await response.text();
            } catch (error) {
                target.textContent = 'Sin conexión';
            }
        }
    }

    refreshSensors();
    window.setInterval(refreshSensors, 2000);
})();
</script>
</body>
</html>
