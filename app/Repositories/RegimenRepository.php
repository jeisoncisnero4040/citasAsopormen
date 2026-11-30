<?php
namespace App\Repositories;
use App\Dtos\GetRegimenDto;
use App\Domain\Regimen;
use App\Interfaces\RegimenPort;

use App\Persistence\Ports\DatabasePort;
use App\Persistence\Domain\QueryBuilder;
use App\Persistence\Domain\FilterBuilder;
class RegimenRepository implements RegimenPort
{
    private string $table = 'tipodiag';

    public function __construct(private DatabasePort $database)
    {
    }
    public function findRegimen(GetRegimenDto $dto): array
    {
        $query = QueryBuilder::create()
            ->withSelect($this->table , ['codigo', 'tipodiag','codigo_SISPRO','es_subsidiado'])
            ->withFilterBuilder(
                FilterBuilder::create()
                    ->add('codigo', $dto->getId())
                    ->addRaw("codigo_SISPRO <> ''" )
                    ->addRaw("activo = 1")
            );

        $result = $this->database->executeExecutable($query,'select','obtener regimen');
        return array_map(fn($item) => Regimen::fromArray((array) $item), $result);
    }
}