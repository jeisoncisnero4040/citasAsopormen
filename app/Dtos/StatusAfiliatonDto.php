<?php
namespace App\Dtos;

use App\Domain\Eps;
use App\Enums\TypeClientEnum;
use App\Domain\Code;

class StatusAfiliatonDto
{
    public function __construct(
        private Code $eps,
        private Code $covenant,
        private TypeClientEnum $typeClient,
        private ?Code $sisbenGroup = null,
    
    )
    {
    }
    public function getEps(): Code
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


    public function getSisbenGroup(): ?Code
    {
        return $this->sisbenGroup;
    }
    public static function fromArray(array $data): self
    {
        return new self(
            new Code($data['entidad']),
            new Code($data['convenio']),
            TypeClientEnum::from($data['tipo_usuario']),
            isset($data['grupo']) ? new Code($data['grupo']) : null,
        );
    }


}