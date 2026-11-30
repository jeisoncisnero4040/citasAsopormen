<?php

namespace App\Services;
use App\Dtos\GetRegimenDto;
use App\Domain\Regimen;
use App\Interfaces\RegimenPort;

class RegimenService
{
    private RegimenPort $regimenRepository;

    public function __construct(RegimenPort $regimenRepository)
    {
        $this->regimenRepository = $regimenRepository;
    }

    public function findRegimen(GetRegimenDto $dto): ?Regimen
    {
        $regims =  $this->regimenRepository->findRegimen($dto);
        return $regims[0] ?? null;
    }
}