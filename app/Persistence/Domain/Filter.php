<?php

namespace App\Persistence\Domain;

class Filter
{
    private string $query;
    private array $bindings;

    public function __construct(string $query, array $bindings)
    {
        $this->query    = $query;
        $this->bindings = $bindings;
    }

    public function __toString(): string
    {
        return $this->query;
    }

    public function getBindings(): array
    {
        return $this->bindings;
    }
}
