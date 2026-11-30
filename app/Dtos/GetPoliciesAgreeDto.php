<?php

namespace App\Dtos;

use App\Domain\Code;

class GetPoliciesAgreeDto
{


    public function __construct(private ?Code $id = null, private ?Code $clientCode = null)
    {}

    public function getId(): ?Code
    {
        return $this->id;
    }
    public function getClientCode(): ?Code
    {
        return $this->clientCode;
    }
    public static function fromArray(array $data): self
    {
        $id = isset($data['id']) ? new Code($data['id']) : null;
        $clientCode = isset($data['clientCode']) ? new Code($data['clientCode']) : null;
        return new self($id, $clientCode);
    }
}