<?php

namespace App\Domain;
use App\Interfaces\Serializable;

class Regimen implements Serializable
{
    public function __construct(
        private int $id,
        private string $name,
        private Code $sispro,
        private bool $isContribory,
        private bool $isSubsidized
    )
    {
        if (!$this->isContribory && !$this->isSubsidized) {
            throw new \InvalidArgumentException("El régimen debe ser contribuyente o subsidiado.");
        }
        if ($this->isContribory && $this->isSubsidized) {
            throw new \InvalidArgumentException("El régimen no puede ser contribuyente y subsidiado al mismo tiempo.");
        }
    }
    public function getId(): int
    {
        return $this->id;
    }
    public function getName(): string
    {
        return $this->name;
    }
    public function getSispro(): Code
    {
        return $this->sispro;
    }
    public function isSubsidized(): bool
    {
        return $this->isSubsidized;
    }
    public function isContribory(): bool
    {
        return $this->isContribory;
    }
    public static function fromArray(array $data): Regimen
    {
        return new Regimen(
            $data['codigo'],
            $data['tipodiag'],
            new Code($data['codigo_SISPRO']),
            !(bool)$data['es_subsidiado'],
            (bool)$data['es_subsidiado']
        );
    }
    public function toArray(): array
    {
        return [
            'codigo' => $this->id,
            'tipodiag' => $this->name,
            'codigo_SISPRO' => $this->sispro->getCode(),
            'es_contribuyente' => $this->isContribory,
            'es_subsidiado' => $this->isSubsidized,
        ];
    }
}