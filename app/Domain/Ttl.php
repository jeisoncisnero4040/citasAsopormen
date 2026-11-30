<?php

namespace App\Domain;

class Ttl {
    private int $seconds;

    public function __construct(int $seconds)
    {
        $this->seconds = $seconds;
    }
    public function getSeconds(): int
    {
        return $this->seconds;
    }
}