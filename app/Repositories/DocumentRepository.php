<?php

namespace App\Repositories;

use App\Interfaces\DocumentPort;

use App\Persistence\Ports\DatabasePort;
use App\Dtos\GetDocumentDto;
use App\Domain\Document;
use App\Persistence\Domain\QueryBuilder;
use App\Persistence\Domain\FilterBuilder;


class DocumentRepository implements DocumentPort
{
    private string $table = 'tipo_doc';
    public function __construct(
        private DatabasePort $db
    )
    {
    }
    public function get(GetDocumentDto $dto): array
    {
        $query = QueryBuilder::create()
            ->withSelect($this->table,['cod','documento','tipo','id'])
            ->withFilterBuilder(
                FilterBuilder::create()
                ->add('tipo', $dto->getCode()->getCode())

            );
            
        $result = $this->db->executeExecutable(executable: $query,type:'select',action:'obtener tipos de documento');
        if (empty($result)) {
            return [];
        }

        return array_map(fn($item) => Document::fromArray((array)$item), $result);
    }
}