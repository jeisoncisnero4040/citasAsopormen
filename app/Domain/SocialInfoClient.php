<?php

namespace App\Domain;

use App\Domain\Code;
use App\Enums\Zone;

use App\Exceptions\CustomExceptions\BadRequestException;


class SocialInfoClient{

    public function __construct(

        private Zone $zone,
        private bool $disability,
        private bool $canSign,
        private ?Code $DisabilityType = null,
        private ?Code $poblationalGroup = null,
        private ?Code $etnia = null,

    )    {
        if ($this->disability && !$this->DisabilityType ) {
            throw new BadRequestException('El tipo de discapacidad debe ser proporcionado si se indica que hay discapacidad.');
        }
    }
    public function getZone(): Zone {
        return $this->zone;
    }
    public function hasDisability(): bool {
        return $this->disability;
    }
    public function canSign(): bool {
        return $this->canSign;
    }
    public function getDisabilityType(): ?Code {
        return $this->DisabilityType;
    }
    public function getPoblationalGroup(): ?Code {
        return $this->poblationalGroup;
    }
    public function getEtnia(): ?Code {
        return $this->etnia;
    }
    public static function fromArray(array $data): SocialInfoClient {
        return new self(
            zone: Zone::from($data['zona']),
            disability: (bool)($data['discapacidad'] ?? false),
            canSign: (bool)($data['firmar'] ?? false),
            DisabilityType: isset($data['discapacidad_tipo']) ? new Code($data['discapacidad_tipo']) : null,
            poblationalGroup: isset($data['poblacion']) ? new Code($data['poblacion']) : null,
            etnia: isset($data['etnia']) ? new Code($data['etnia']) : null
        );
    }
}
