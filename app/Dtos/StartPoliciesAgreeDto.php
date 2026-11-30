<?php

namespace App\Dtos;

use App\Exceptions\CustomExceptions\BadRequestException;

class StartPoliciesAgreeDto
{
    public function __construct(
        private string $clientCode
    ) {}
    public function getClientCode(): string
    {
        return $this->clientCode;
    }
    public static function fromArray(array $data): self
    {
        if (empty($data['clientCode'])) {
            throw new BadRequestException("El codigo del cliente es requerido");
        }
        return new self((string) $data['clientCode']);
    }
}