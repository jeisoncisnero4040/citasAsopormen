<?php

namespace App\Persistence\Contracts;

interface Executable
{
    public function toQuery(): string;
    public function getBindings(): array;
}
