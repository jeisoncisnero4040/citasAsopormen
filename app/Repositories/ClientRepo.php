<?php

namespace App\Repositories;

use App\Interfaces\ClientPort;
use App\Serializers\ClientPersistenceData;
use App\Domain\Code;

use App\Persistence\Ports\DatabasePort;
use App\Persistence\Domain\FilterBuilder;
use App\Persistence\Domain\QueryBuilder;
use App\Dtos\GetClientDto;
use App\Models\ClientView;
use App\Models\ClientModel;
use App\Constanst\Client AS ClientConst;

class ClientRepo implements ClientPort
{
    
    public function __construct(
        private DatabasePort $db

    ) {}

    public function store(ClientPersistenceData $data): Code
    {   
        $queryClient = QueryBuilder::create()
            ->withInsertFromEntity('cliente',$data->getToClient());
        $queryClientTwo = QueryBuilder::create()
            ->withInsertFromEntity('cliente2',$data->getToClientTwo());
        $queryNits = QueryBuilder::create()
            ->withInsertFromEntity('nits',$data->getToNits());
        $this->db->transactional(function() use ($queryClient, $queryClientTwo, $queryNits) {
            $this->db->executeExecutable($queryClient,'insert','guardar cliente');
            $this->db->executeExecutable($queryClientTwo,'insert','guardar cliente two');
            $this->db->executeExecutable($queryNits,'insert','guardar nits');
        },'crear cliente');
        return $data->getToClient()->getClient()->getCode(); // Replace with actual code generation logic if needed
    }
    public function get(GetClientDto $dto): array
    {
        $query = QueryBuilder::create()
            ->withBaseQuery(ClientConst::BASE_QUERY)
            ->withFilterBuilder($this->buildFilter($dto));
        $result = $this->db->executeExecutable($query, 'select', 'obtener cliente');
        return array_map(fn($item) => ClientView::fromArray((array)$item), $result);
    }
    private function buildFilter(GetClientDto $dto): FilterBuilder
    {
        $filter = FilterBuilder::create()
            ->add('c.codigo', $dto->getText());

        return $filter;
    }
}