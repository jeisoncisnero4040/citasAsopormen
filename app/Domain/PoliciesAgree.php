<?php

namespace App\Domain;
use App\Domain\Date;
use App\Domain\OptCode;
use App\Domain\Code;
use App\Exceptions\CustomExceptions\BadRequestException;
use App\Domain\Uuid;
use App\Domain\Phone;
use App\Interfaces\Serializable;
use App\Serializers\PoliciesAgreeSerializer;
use App\Serializers\OptCodeSerializer;
use App\Domain\MetadataPoliciesAccepted;



class PoliciesAgree implements Serializable{
    public function __construct(
        private Code $id,
        private Code $clientCode,
        private Phone $phone,
        private Date $createdAt,
        private bool $agreed = false,
        private ?OptCode $optCode = null,
        private ?Date $revokedAt = null,
        private ?Date $acceptedAt = null,
        private ?MetadataPoliciesAccepted $metadata = null,
        private array $dataMessage = []
    )
    { 
        $this->optCode ??= new OptCode($this->id);
        $this->metadata ??= new MetadataPoliciesAccepted($this->id);
    }
    public function getId(): Code
    {
        return $this->id;
    }
    public function getClientCode(): Code
    {
        return $this->clientCode;
    }

    public function getCreatedAt(): Date
    {
        return $this->createdAt;
    }

    public function getPhone(): Phone
    {
        return $this->phone;
    }

    public function getOptCode(): OptCode
    {
        return $this->optCode;
    }   
    public function getAcceptedAt(): ?Date
    {
        return $this->acceptedAt;
    }
    public function getRevokedAt(): ?Date
    {
        return $this->revokedAt;
    }
    public function isAgreed(): bool
    {
        return $this->agreed;
    }
    public function getDataMessage(): array
    {
        return $this->dataMessage;
    }
    public function setDataMessage(array $dataMessage): void
    {
        $this->dataMessage = $dataMessage;
    }

    public function agree(Code $codeFromClient): void
    {
        if ($this->agreed) {throw new BadRequestException("Las politicas ya fueron aceptadas");}
        if (!$this->optCode->isGenerated()) {throw new BadRequestException("No se ha generado un codigo OTP");}
        if ($this->optCode->isExpired()) {throw new BadRequestException("El Codigo ingresado ha Expirado");}
        if (!$this->optCode->validate($codeFromClient)) {throw new BadRequestException("El Codigo ingresado no es valido");
        }
        $this->agreed = true;
        $this->acceptedAt = Date::now();
        $this->revokedAt = null;
    }
    public function revoke(): void
    {
        $this->agreed = false;
        $this->revokedAt = Date::now();
    }
    public function isRevoked(): bool
    {
        return !$this->agreed && $this->revokedAt !== null;
    }
    public function setOptCode(OptCode $optCode): void
    {
        $this->optCode = $optCode;
    }
    public function setMetadata(MetadataPoliciesAccepted $metadata): void
    {
        $this->metadata = $metadata;
    }
    public function getMetadata(): MetadataPoliciesAccepted
    {
        return $this->metadata;
    }
    public static function new(Code $clientCode, Phone $phone): PoliciesAgree
    {
        return new PoliciesAgree(
            id:new Code(Uuid::generate()->getValue()),
            clientCode:$clientCode,
            phone:$phone,
            createdAt: Date::now());
    }
    public function toArray(): array
    {
        return PoliciesAgreeSerializer::serialize($this);
    }
    public static function fromBruteArray(array $data): self {
        $policiesAgree = PoliciesAgreeSerializer::deserialize($data);
        $data['id_politica'] = $data['id'];
        $policiesAgree->setOptCode(OptCodeSerializer::deserialize($data));
        $policiesAgree->setMetadata(MetadataPoliciesAccepted::fromArray($data));
        return $policiesAgree;
    }
}