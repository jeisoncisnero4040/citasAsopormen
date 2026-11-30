<?php

namespace App\Domain;
use App\Domain\ClientID;
use App\Domain\StatusAfiliation;
use App\Domain\ClientName;
use App\Domain\Addres;
use App\Domain\ClientInfo;
use App\Domain\ContactInfo;
use App\Domain\SocialInfoClient;
use App\Domain\Observations;
use App\Domain\Companion;
use App\Domain\ClientTrazability;
use App\Domain\Code;
use App\Enums\ClientStatus;
use App\Models\District;
use App\utils\NumDocsHelper;

class Client
{
    public function __construct(
        private ClientID $clientID,
        private StatusAfiliation $statusAfiliation,
        private ClientName $clientName,
        private Addres $addres,
        private ClientInfo $info,
        private ContactInfo $contactInfo,
        private SocialInfoClient $socialInfoClient,
        private Companion $companion,
        private ClientTrazability $trazability,
        private ?Observations $observations = null,
        private ?Code $code= null,
        private ?Code $dv = null,
        private ClientStatus $status = ClientStatus::INACTIVO,
        private ?District $district = null,
        
    )
    {
        $this->dv = new Code(
                (string) NumDocsHelper::calculateDV($this->clientID
                                            ->getCode()
                                            ->getCode())
            );
    }

    public function getClientID(): ClientID
    {
        return $this->clientID;
    }

    public function getStatusAfiliation(): StatusAfiliation
    {
        return $this->statusAfiliation;
    }

    public function getClientName(): ClientName
    {
        return $this->clientName;
    }

    public function getAddres(): Addres
    {
        return $this->addres;
    }

    public function setClientID(ClientID $clientID): void
    {
        $this->clientID = $clientID;
    }

    public function setStatusAfiliation(StatusAfiliation $statusAfiliation): void
    {
        $this->statusAfiliation = $statusAfiliation;
    }

    public function setClientName(ClientName $clientName): void
    {
        $this->clientName = $clientName;
    }

    public function setAddres(Addres $addres): void
    {
        $this->addres = $addres;
    }

    public function getClientInfo(): ClientInfo
    {
        return $this->info;
    }

    public function getContactInfo(): ContactInfo
    {
        return $this->contactInfo;
    }

    public function getSocialInfoClient(): SocialInfoClient
    {
        return $this->socialInfoClient;
    }

    public function setClientInfo(ClientInfo $info): void
    {
        $this->info = $info;
    }

    public function setContactInfo(ContactInfo $contactInfo): void
    {
        $this->contactInfo = $contactInfo;
    }

    public function setSocialInfoClient(SocialInfoClient $socialInfoClient): void
    {
        $this->socialInfoClient = $socialInfoClient;
    }

    public function getCompanion(): Companion
    {
        return $this->companion;
    }

    public function setCompanion(Companion $companion): void
    {
        $this->companion = $companion;
    }

    public function getObservations(): ?Observations
    {
        return $this->observations;
    }

    public function setObservations(?Observations $observations): void
    {
        $this->observations = $observations;
    }
    public function validate(): void
    {
        $this->statusAfiliation->validate();
        $this->clientID->validateAge($this->info);
    }
    public function getTrazability(): ClientTrazability
    {
        return $this->trazability;
    }
    
    public function setTrazability(ClientTrazability $trazability): void
    {
        $this->trazability = $trazability;
    }
    public function getCode(): ?Code
    {
        return $this->code;
    }

    public function getStatus(): ClientStatus
    {
        return $this->status;
    }

    public function setStatus(ClientStatus $status): void
    {
        $this->status = $status;
    }

    public function getDistrict(): ?District
    {
        return $this->district;
    }

    public function setDistrict(District $district): void
    {
        $this->district = $district;
    }

    public function setCode(?Code $code): void
    {
        $this->code = $code;
    }
    public function getDV(): ?Code
    {
        return $this->dv;
    }

    public function setDV(?Code $dv): void
    {
        $this->dv = $dv;
    }


}