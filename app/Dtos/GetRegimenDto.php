<?php

namespace App\Dtos;

class GetRegimenDto
{
    public function __construct(
        private int $id
    ) {}
    public function getId(): int
    {
        return $this->id;
    }
}