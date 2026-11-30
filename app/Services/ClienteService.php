<?php

namespace App\Services;
use App\Models\ClientView;
use App\Domain\Document;
use App\Domain\Eps;
use App\Domain\Regimen;
use App\Dtos\GetDocumentDto;
use App\Dtos\GetEpsDto;
use App\Dtos\StoreClientDto;
use App\Exceptions\CustomExceptions\NotFoundException;
use App\Mappers\StoreClientMapper;
use App\Models\UserRequesting;
use App\Interfaces\ClientRepositoryInterface as  DeprecatedClientPort;
use App\Domain\Code;
use App\Models\District;
use App\Serializers\ClientPersistenceData;
use App\Interfaces\ClientPort;
use App\Dtos\GetClientDto;

class ClienteService
{
    public function __construct(
        private DistrictService $districtService,
        private EpsService $epsService,
        private RegimenService $regimenService,
        private DocumentService $documentService,
        private DeprecatedClientPort $repo,
        private ClientPort $clientPort,
    ) {}

    public function store(StoreClientDto $dto, UserRequesting $userRequesting): Code
    {
        $district = $this->resolveMunicipality($dto);
        $eps = $this->resolveEps($dto);
        $document = $this->resolveDocument($dto);
        $regimen = $this->resolveRegimen($dto);

        $client=StoreClientMapper::toDomain(
            dto: $dto,
            eps: $eps,
            document: $document,
            regimen: $regimen,
            userRequesting: $userRequesting
        );
        $client->setDistrict($district);
        $client->setCode($this->resolveCode());

        return $this->clientPort->store(new ClientPersistenceData($client));
    }
    /**
     * Obtiene los clientes según los criterios especificados en el DTO.
     *
     * @param GetClientDto $dto
     * @return ClientView[]
     */
    public function get(GetClientDto $dto): array
    {
        return $this->clientPort->get($dto);
    }
    public function find(GetClientDto $dto): ?ClientView
    {
        $clients = $this->clientPort->get($dto);
        return $clients[0]??null;
    }


    private function resolveMunicipality(StoreClientDto $dto): District
    {
        $municipalityCode = $dto->getAddres()->getMunicipality()->getCode();
        return $this->districtService->get(code: $municipalityCode);
    }

    private function resolveEps(StoreClientDto $dto): Eps
    {
        return $this->epsService->find(
            dto: new GetEpsDto(code: $dto->getStatusAfiliaton()->getEps())
        );
    }

    private function resolveDocument(StoreClientDto $dto): Document
    {
        $document = $this->documentService->find(
            dto: new GetDocumentDto(code: new Code($dto->getClientID()->getDocumentType()->value))
        );
        if ($document === null) {
            throw new NotFoundException('No se encontró el tipo de documento solicitado.');
        }

        return $document;
    }

    private function resolveRegimen(StoreClientDto $dto): Regimen
    {
        $regimen = $this->regimenService->findRegimen($dto->getRegimen());

        if ($regimen === null) {
            throw new NotFoundException('No se encontró el régimen solicitado.');
        }

        return $regimen;
    }
    private function resolveCode():Code
    {
        $lastClient=$this->repo->getLastHistory();
        $lastCode = $lastClient[0]->codigo ?? '0000000000';
        $newCode = str_pad(((int)$lastCode) + 1, 10, '0', STR_PAD_LEFT);
        return new Code($newCode);
    }
}
