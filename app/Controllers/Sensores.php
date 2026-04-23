<?php

namespace App\Controllers;

use App\Models\SensoresModel;
use CodeIgniter\HTTP\ResponseInterface;
use Throwable;

class Sensores extends BaseController
{
    private SensoresModel $sensoresModel;

    public function __construct()
    {
        $this->sensoresModel = new SensoresModel();
    }

    public function temp(): ResponseInterface
    {
        $row = $this->sensoresModel->latestTemperaturaRow();
        $value = $row['temperatura'] ?? 'Sin datos';

        return $this->htmlValue((string) $value);
    }

    public function hum(): ResponseInterface
    {
        $row = $this->sensoresModel->latestTemperaturaRow();
        $value = $row['humedad'] ?? 'Sin datos';

        return $this->htmlValue((string) $value);
    }

    public function gas(): ResponseInterface
    {
        $status = $this->sensoresModel->latestStatus('sensor_gas');
        $message = $status === null ? 'Sin datos' : ($status === 1 ? 'Hay gas' : 'No hay gas');

        return $this->htmlValue($message);
    }

    public function fuego(): ResponseInterface
    {
        $status = $this->sensoresModel->latestStatus('sensor_fuego');
        $message = $status === null ? 'Sin datos' : ($status === 1 ? 'Hay fuego' : 'No hay fuego');

        return $this->htmlValue($message);
    }

    public function luz(): ResponseInterface
    {
        $status = $this->sensoresModel->latestStatus('sensor_luz');
        $message = $status === null ? 'Sin datos' : ($status === 1 ? 'Luz encendida' : 'Luz apagada');

        return $this->htmlValue($message);
    }

    public function store(): ResponseInterface
    {
        $chipid = (string) $this->request->getPost('chipid');
        $temperatura = (string) $this->request->getPost('temperatura');
        $humedad = (string) $this->request->getPost('humedad');

        if ($chipid === '' || $temperatura === '' || $humedad === '') {
            return $this->response
                ->setStatusCode(400)
                ->setContentType('text/plain', 'UTF-8')
                ->setBody('Missing required fields');
        }

        try {
            $this->sensoresModel->insertTemperaturaReading($chipid, $temperatura, $humedad);

            return $this->response
                ->setContentType('text/plain', 'UTF-8')
                ->setBody('New record created successfully');
        } catch (Throwable $e) {
            log_message('error', 'Sensor insert failed: {message}', ['message' => $e->getMessage()]);

            return $this->response
                ->setStatusCode(503)
                ->setContentType('text/plain', 'UTF-8')
                ->setBody('Database unavailable');
        }
    }

    private function htmlValue(string $value): ResponseInterface
    {
        return $this->response
            ->setContentType('text/html', 'UTF-8')
            ->setBody('<h1 class="no-margins">' . esc($value) . '</h1>');
    }
}