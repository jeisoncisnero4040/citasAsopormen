<?php

namespace App\Dtos;
use App\Domain\ClientID;
use App\Domain\ClientName;
use App\Domain\Addres;
use App\Domain\ClientInfo;
use App\Domain\ContactInfo;
use App\Domain\SocialInfoClient;
use App\Domain\Observations;
use App\Domain\Companion;
use App\Domain\Code;
use App\Dtos\GetRegimenDto;
use App\Dtos\StatusAfiliatonDto;
use App\Enums\ClientStatus;


class StoreClientDto
{
    public function __construct(
       private ClientID $clientID,
       private ClientName $clientName,
       private Addres $addres,
       private ClientInfo $clientInfo,
       private ContactInfo $contactInfo,
       private SocialInfoClient $socialInfoClient,
       private StatusAfiliatonDto $statusAfiliaton,
       private Companion $companion,
       private GetRegimenDto $regimen,
       private ?Observations $observations,
       private ClientStatus $status = ClientStatus::INACTIVO,
       
    ) {}
    public function getStatusAfiliaton(): StatusAfiliatonDto
    {
        return $this->statusAfiliaton;
    }
    public function getAddres(): Addres
    {
        return $this->addres;
    }
    public function getRegimen(): GetRegimenDto
    {
        return $this->regimen;
    }
    public function getClientID(): ClientID
    {
        return $this->clientID;
    }
    public function getClientName(): ClientName
    {
        return $this->clientName;
    }
    public function getClientInfo(): ClientInfo
    {
        return $this->clientInfo;
    }
    public function getContactInfo(): ContactInfo
    {
        return $this->contactInfo;
    }
    public function getSocialInfoClient(): SocialInfoClient
    {
        return $this->socialInfoClient;
    }
    public function getCompanion(): Companion
    {
        return $this->companion;
    }
    public function getObservations(): ?Observations
    {
        return $this->observations;
    }
    public function getStatus(): ClientStatus
    {
        return $this->status;
    }

    public static function fromArray(array $data): self
    {
        return new self(
            ClientID::fromArray($data),
            ClientName::fromArray($data),
            Addres::fromArray($data),
            ClientInfo::fromArray($data),
            ContactInfo::fromArray($data),
            SocialInfoClient::fromArray($data),
            StatusAfiliatonDto::fromArray($data),
            Companion::fromArray($data),
            new GetRegimenDto($data['regimen']),
            isset($data['observaciones']) ? new Observations($data['observaciones']) : null,
            (bool) ($data['activo'] ?? false) ? ClientStatus::ACTIVO : ClientStatus::INACTIVO,
        );
    }
    
}