<?php

namespace App\Serializers;

use App\Domain\Client;
use App\Interfaces\Serializable;

class ClientPersistenceData
{
    private ToClient $client;
    private ToClientTwo $clientTwo;
    private ToNits $nits;

    public function __construct(Client $client)
    {
        $this->client = new ToClient($client);
        $this->clientTwo = new ToClientTwo($client);
        $this->nits = new ToNits($client);
    }
    public function getToClient(): ToClient
    {
        return $this->client;
    }
    public function getToClientTwo(): ToClientTwo
    {
        return $this->clientTwo;
    }
    public function getToNits(): ToNits
    {
        return $this->nits;
    }
    public function toArray(): array
    {
        return [
            'cliente' => $this->client->toArray(),
            'cliente2' => $this->clientTwo->toArray(),
            'nits' => $this->nits->toArray(),
        ];
    }
}
