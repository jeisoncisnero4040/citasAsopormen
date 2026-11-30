<?php

namespace App\Domain;
use Illuminate\Support\Str;

class Uuid
{
    public function __construct(
        private string $value
    ) {}

    public function getValue(): string
    {
        return $this->value;
    }
    public static function generate(): Uuid
    {
        return new Uuid(Str::uuid()->toString());
    }
}