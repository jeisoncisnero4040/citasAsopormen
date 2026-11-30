<?php

namespace App\Interfaces;
use App\Serializers\ClientPersistenceData;
use App\Domain\Code;
use App\Dtos\GetClientDto;
use App\Models\ClientView;

interface ClientPort
{
    public function store(ClientPersistenceData $data): Code;
    /**
     * @return ClientView[]
     */
    public function get(GetClientDto $dto):array;
}