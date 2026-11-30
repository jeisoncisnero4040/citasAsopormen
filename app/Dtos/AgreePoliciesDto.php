<?php

namespace App\Dtos;
use App\Domain\Code;
use App\Domain\Ip;
use App\Exceptions\CustomExceptions\BadRequestException;

class AgreePoliciesDto {
    public function __construct(
        private readonly Code $id,
        private readonly Code $optCode,
        private readonly Ip $IpAddress,
        private readonly Code $UserAgent
    ) {}
    public function getId(): Code
    {
        return $this->id;
    }

    public function getOptCode(): Code
    {
        return $this->optCode;
    }

    public function getIpAddress(): Ip
    {
        return $this->IpAddress;
    }

    public function getUserAgent(): Code
    {
        return $this->UserAgent;
    }
    public static function fromArray(array $data,string $ipAddress,string $userAgent): self
    {
        if (empty($data['optCode'])) {
            throw new BadRequestException("El codigo OTP es requerido");
        }
        return new self(
            new Code($data['id']),
            new Code((string) $data['optCode']),
            new Ip($ipAddress),
            new Code($userAgent)
        );
    }
}