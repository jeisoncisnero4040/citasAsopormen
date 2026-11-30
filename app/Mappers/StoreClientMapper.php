<?php

namespace App\Mappers;

use App\Domain\Client;
use App\Domain\ClientTrazability;
use App\Domain\Document;
use App\Domain\Eps;
use App\Domain\Regimen;
use App\Domain\StatusAfiliation;
use App\Dtos\StatusAfiliatonDto;
use App\Dtos\StoreClientDto;
use App\Models\UserRequesting;

class StoreClientMapper
{
    public static function toDomain(
        StoreClientDto $dto,
        Eps $eps,
        ?Document $document,
        Regimen $regimen,
        UserRequesting $userRequesting
    ): Client {
        $clientID = $dto->getClientID()->withDocument($document);

        return new Client(
            clientID: $clientID,
            statusAfiliation: self::mapStatusAfiliation(
                dto: $dto->getStatusAfiliaton(),
                eps: $eps,
                regimen: $regimen
            ),
            clientName: $dto->getClientName(),
            addres: $dto->getAddres(),
            info: $dto->getClientInfo(),
            contactInfo: $dto->getContactInfo(),
            socialInfoClient: $dto->getSocialInfoClient(),
            companion: $dto->getCompanion(),
            trazability: ClientTrazability::new($userRequesting),
            observations: $dto->getObservations(),
            status: $dto->getStatus()
        );
    }

    private static function mapStatusAfiliation(
        StatusAfiliatonDto $dto,
        Eps $eps,
        Regimen $regimen
    ): StatusAfiliation {
        return new StatusAfiliation(
            eps: $eps,
            covenant: $dto->getCovenant(),
            typeClient: $dto->getTypeClient(),
            regimen: $regimen,
            sisbenGroup: $dto->getSisbenGroup()
        );
    }
}
