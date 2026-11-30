<?php

namespace App\Domain;
use App\Domain\Code;
use App\Domain\Regimen;
use App\Enums\TypeClientEnum;
use App\Domain\Eps;
use App\Exceptions\CustomExceptions\ServerErrorException;


class StatusAfiliation
{
    public function __construct(
        private Eps $eps,
        private Code $covenant,
        private TypeClientEnum $typeClient,
        private Regimen $regimen,
        private ?Code $sisbenGroup = null,
    
    )
    {
    }
    public function getEps(): Eps
    {
        return $this->eps;
    }

    public function getCovenant(): Code
    {
        return $this->covenant;
    }

    public function getTypeClient(): TypeClientEnum
    {
        return $this->typeClient;
    }

    public function getRegimen(): Regimen
    {
        return $this->regimen;
    }

    public function getSisbenGroup(): ?Code
    {
        return $this->sisbenGroup;
    }
    public function validate(): void
    {
        $this->validateRegimen();
    }

    private function validateRegimen(): void
    {
        if($this->typeClient === TypeClientEnum::Cotizante && $this->regimen->isSubsidized()) {
            throw new ServerErrorException("El usuario cotizante debe pertenecer al régimen contributivo.");
        }
    }



}