<?php
namespace App\Domain;
use App\Domain\Code;
use App\Domain\Phone;
use App\Whatsapp\Ports\Posicionable;
use App\Domain\ClientName;
class DataMsmsAgreePolicies implements Posicionable
{
    public function __construct(

        private readonly Code $id,
        private readonly ClientName $clientName
    )
    { }
    public function getClientName(): ClientName
    {
        return $this->clientName;
    }

    public function getId(): Code
    {
        return $this->id;
    }

    public function positions(): array
    {
        return [
            '1'=> $this->clientName->getFullName(),
            '2'=> $this->id->getCode(),
        ];
    }
}