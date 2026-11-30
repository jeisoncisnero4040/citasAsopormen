<?php

namespace App\Domain;
use App\Domain\ClientName;
use App\Domain\Code;
use App\Domain\PhoneClient;

class Companion{

    public function __construct(
        private ClientName $name,
        private Code $relationship,
        private PhoneClient $contactInfo,
        private ?Code $codeIdentity = null
    )
    {
    }
    public function getName(): ClientName
    {
        return $this->name;
    }

    public function getRelationship(): Code
    {
        return $this->relationship;
    }

    public function getContactInfo(): PhoneClient
    {
        return $this->contactInfo;
    }

    public function getCodeIdentity(): ?Code
    {
        return $this->codeIdentity;
    }
    public static function fromArray(array $data): self
    {
        return new self(
            new ClientName(
                $data['a_primer_nombre'] ?? '',
                $data['a_segundo_nombre'] ?? '',
                $data['a_primer_apellido'] ?? '',
                $data['a_segundo_apellido'] ?? ''
            ),
            new Code($data['a_parentezco']),
            PhoneClient::createFromBruteString($data['a_contacto']),
            isset($data['a_documento']) ? new Code($data['a_documento']) : null
        );
    }

}