<?php

namespace App\Services;

use App\Dtos\GetExrenalProcedureDto;
use App\Models\ExternProcedure;
use App\Exceptions\CustomExceptions\BadRequestException;
use App\Interfaces\ExternalProcedurePort;
use App\Strategies\GetExternalProcedureStrategy;
use App\Strategies\DirectExternalProcedureStrategy;
use App\Strategies\ProcedureByEpsStrategy;

final class ExternalProceduresService{
    private ExternalProcedurePort $repository;
    public function __construct(ExternalProcedurePort $repository)
    {
        $this->repository = $repository;
    }
    /**
     * Obtiene los procedimientos externos según los criterios proporcionados en el DTO.
     *
     * @param GetExrenalProcedureDto $dto
     * @return array
     * @throws BadRequestException si la entrada no es válida
     */
    public function getProcedures(GetExrenalProcedureDto $dto): array
    {
        if (!$dto->isValid()) {
            throw new BadRequestException('Entrada inválida: epsCode, covenantCode y tarife son requeridos.', 400);
        }
        $strategy = new GetExternalProcedureStrategy([
            new DirectExternalProcedureStrategy($this->repository),
            new ProcedureByEpsStrategy($this->repository)
        ]);
        $procedures = $strategy->resolve($dto)->execute($dto);
        return $procedures;

    }
    public function find(GetExrenalProcedureDto $dto):ExternProcedure
    {
        if (!$dto->isValid()) {
            throw new BadRequestException('Entrada inválida: epsCode, covenantCode y tarife son requeridos.', 400);
        }
        $strategy = new GetExternalProcedureStrategy([
            new DirectExternalProcedureStrategy($this->repository),
            new ProcedureByEpsStrategy($this->repository)
        ]);
        $procedures = $strategy->resolve($dto)->execute($dto);
        if(count($procedures) !== 1){
            throw new BadRequestException('No se encontró un procedimiento externo único.', 400);
        }
        return $procedures[0];
    }

}