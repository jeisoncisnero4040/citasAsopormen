<?php

namespace App\Domain;

use App\Domain\Code;

class Addres{
    public function __construct(
        private Code $country,
        private Code $municipality,
        private string $neighborhood,
        private string $address
    ){}
    public function getCountry(): Code
    {
        return $this->country;
    }

    public function getMunicipality(): Code
    {
        return $this->municipality;
    }

    public function getNeighborhood(): string
    {
        return $this->neighborhood;
    }

    public function getAddress(): string
    {
        return $this->address;
    }
    public static function fromArray(array $data): self
    {
        return new self(
            new Code($data['pais']),
            new Code($data['municipio']),
            $data['barrio'],
            $data['direccion']
        );
    }
}