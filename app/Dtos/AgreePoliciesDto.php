<?php

namespace App\Dtos;
use App\Domain\Code;
use App\Domain\Ip;
use App\Exceptions\CustomExceptions\BadRequestException;

class AgreePoliciesDto {
    public function __construct(
        private readonly Code $id,
        private readonly Ip $IpAddress,
        private readonly Code $UserAgent
    ) {}
    public function getId(): Code
    {
        return $this->id;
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
        return new self(
            new Code($data['id']),
            new Ip($ipAddress),
            new Code($userAgent)
        );
    }
}