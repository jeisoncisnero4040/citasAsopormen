<?php

namespace App\Persistence\Contracts;

interface Measurable
{
    public function record(string $type, string $action, float $duration, int $rows, bool $error): void;
}
