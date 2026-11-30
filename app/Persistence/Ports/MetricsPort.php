<?php

namespace App\Persistence\Ports;

interface MetricsPort
{
    public function record(string $type, string $action, float $duration, int $rows, bool $error): void;
}
