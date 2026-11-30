<?php

namespace App\Domain;

use App\Serializers\OptCodeSerializer;
use App\Interfaces\Serializable;

class OptCode implements Serializable {
    public function __construct(
        private Code $idPoliciesAgree,
        private ?string $code = null,
        private ?Date $propagationDate = null,
        private ?Ttl $ttl = null,
    ) {}

    public function getIdPoliciesAgree(): Code
    {
        return $this->idPoliciesAgree;
    }
    public function getCode(): ?string
    {
        return $this->code;
    }
    public function getPropagationDate(): ?Date
    {
        return $this->propagationDate;
    }
    public function getTtl(): ?Ttl
    {
        return $this->ttl;
    }
    public function isGenerated(): bool
    {
        return $this->code !== null && $this->propagationDate !== null && $this->ttl !== null;
    }
    public function isExpired(): bool
    {
        if (!$this->isGenerated()) {
            return true;
        }
        $expirationTime = $this->propagationDate->getTimestamp() + $this->ttl->getSeconds();
        return Date::now()->getTimestamp() > $expirationTime;
    }
    public static function new(Code $idPoliciesAgree): self
    {
        return new self(
            idPoliciesAgree: $idPoliciesAgree,
            code: CodeGenerator::generateCode(),
            propagationDate: Date::now(),
            ttl: new Ttl(600),
        );
    }
    public function validate(Code $code): bool
    {
        return $this->code !== null && $this->code === $code->getCode();
    }

    public function toArray(): array
    {
        return OptCodeSerializer::serialize($this);
    }
    public static function deserialize(array $data): OptCode
    {
        return OptCodeSerializer::deserialize($data);
    }
}
