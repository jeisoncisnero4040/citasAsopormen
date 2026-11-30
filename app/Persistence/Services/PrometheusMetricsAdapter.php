<?php

namespace App\Persistence\Services;

use App\Persistence\Ports\MetricsPort;
use Prometheus\CollectorRegistry;

class PrometheusMetricsAdapter implements MetricsPort
{
    public function __construct(private readonly CollectorRegistry $registry) {}

    public function record(string $type, string $action, float $duration, int $rows, bool $error): void
    {
        $this->registry
            ->getOrRegisterHistogram(
                'database',
                'query_duration_seconds',
                'Duracion de consultas SQL',
                ['type', 'action'],
                [0.001, 0.005, 0.01, 0.05, 0.1, 0.5, 1, 2, 5, 10]
            )
            ->observe($duration, [$type, $action]);

        if ($error) {
            $this->registry
                ->getOrRegisterCounter(
                    'database',
                    'query_errors_total',
                    'Errores en consultas SQL',
                    ['type', 'action']
                )
                ->incBy(1, [$type, $action]);

            return;
        }

        $this->registry
            ->getOrRegisterCounter(
                'database',
                'query_total',
                'Total de consultas SQL ejecutadas',
                ['type', 'action']
            )
            ->incBy(1, [$type, $action]);

        $this->registry
            ->getOrRegisterCounter(
                'database',
                'query_rows_total',
                'Filas leidas o afectadas',
                ['type', 'action']
            )
            ->incBy($rows, [$type, $action]);
    }
}
