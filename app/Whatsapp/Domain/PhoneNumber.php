<?php
namespace App\Whatsapp\Domain;

class PhoneNumber {
    public function __construct(
        private string $number
    ) {}

    public function __toString(): string
    {
        return 'whatsapp:+57' . $this->number;
    }
    public function getNumber(): string
    {
        return $this->number;
    }
}