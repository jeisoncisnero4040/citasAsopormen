<?php

namespace App\Domain;

class Observations
{
    public function __construct(
        private string $observation
    )
    {
    }

    public function getObservation(): string
    {
        return $this->observation;
    }
}