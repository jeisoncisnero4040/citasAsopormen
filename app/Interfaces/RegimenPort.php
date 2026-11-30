<?php
namespace App\Interfaces;
use App\Dtos\GetRegimenDto;
use App\Domain\Regimen;


interface RegimenPort
{
    /**
     * Find regimen records based on the given DTO.
     *
     * @param GetRegimenDto $dto
     * @return Regimen[] Array of Regimen objects
     */
    public function findRegimen(GetRegimenDto $dto): array;
}