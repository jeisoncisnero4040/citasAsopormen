<?php

namespace App\Domain;

class Ip
{
    public function __construct(
        private string $ip
    ) {}
    public function getIp(): string
    {
        return $this->ip;
    }
    public static function fromString(string $ip): Ip
    {
        if(!filter_var($ip, FILTER_VALIDATE_IP)) {
            throw new \InvalidArgumentException("Invalid IP address");
        }
        return new Ip($ip);
    }
}