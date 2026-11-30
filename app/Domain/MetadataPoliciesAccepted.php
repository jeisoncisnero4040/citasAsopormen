<?php

namespace App\Domain;

use App\Domain\Date;
use App\Domain\Code;
use App\Domain\Ip;
use App\Interfaces\Serializable;
use App\Serializers\MetadataPoliciesAgreeSerializer;

class MetadataPoliciesAccepted implements Serializable
{
    public function __construct(
        private Code $PolicieId,
        private ?Date $date = null,
        
        private string $provider = 'TWILLIO',
        private ?Ip $ip = null,
        private ?Code $userAgent = null,
        private ?Code $messageSid=null,

    ) {}
    public function getPolicieId(): Code {
        return $this->PolicieId;
    }
    public function getDate(): ?Date {
        return $this->date;
    }
    public function getMessageSid(): ?Code {
        return $this->messageSid;
    }
    public function getIp(): ?Ip {
        return $this->ip;
    }
    public function getUserAgent(): ?Code {
        return $this->userAgent;
    }
    public function getProvider(): string {
        return $this->provider;
    }
    public function setIdMetadata(Code $idMetadata): void {
        $this->PolicieId = $idMetadata;
    }
    public function setSidMessage(Code $messageSid): void {
        $this->messageSid = $messageSid;
    }
    public function setIp(Ip $ip):void{
        $this->ip = $ip;
    }
    public function setUserAgent(Code $userAgent):void{
        $this->userAgent = $userAgent;
    }
    public static function new(Code $policieId): MetadataPoliciesAccepted {
        return new MetadataPoliciesAccepted(
            PolicieId: $policieId,
            date: Date::now()
        );
    }

    public function toArray(): array
    {
        return MetadataPoliciesAgreeSerializer::serialize($this);
    }

    public static function fromArray(array $data): self {
        return MetadataPoliciesAgreeSerializer::unserialize($data);
    }
}