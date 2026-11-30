<?php

namespace App\Repositories;

use App\Domain\Code;
use App\Interfaces\ClientPort;
use App\Serializers\ClientPersistenceData;
use Illuminate\Support\Facades\Storage;

class FakeClientRepo implements ClientPort
{
    private const DIRECTORY = 'fake_clients';

    public function store(ClientPersistenceData $data): Code
    {
        $code = $data->getToClient()->getClient()->getCode();
        Storage::disk('local')->put(
            self::DIRECTORY . '/' . $code->getCode() . '.json',
            json_encode($data->toArray(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)
        );

        return $code;
    }
}
