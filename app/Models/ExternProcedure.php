<?php

namespace App\Models;
use App\Interfaces\Serializable;


class ExternProcedure implements Serializable{
    private string $code;
    private string $description;
    private string $specialty;
    private bool $isActive;
    private bool $requiresMipres;
    
    public function __construct(string $code, string $description, string $specialty, bool $isActive = true, bool $requiresMipres = false)
    {
        $this->code = $code;
        $this->description = $description;
        $this->specialty = $specialty;
        $this->isActive = $isActive;
        $this->requiresMipres = $requiresMipres;
    }
    public static function fromArray(array $data): self
    {
        return new self(
            $data['cod'],
            $data['nombre'],
            $data['especialidad'],
            (bool)($data['inactivo'] ?? true),
            (bool)($data['obliga_mipres'] ?? false)
        );
    }
    public function getCode(): string
    {
        return $this->code;
    }   
    public function getDescription(): string
    {
        return $this->description;
    }
    public function getSpecialty(): string
    {
        return $this->specialty;            
    }
    public function requiresMipres(): bool
    {
        return $this->requiresMipres;
    }
    public function toArray(): array
    {
        return [
            'code' => $this->code,
            'nombre' => $this->description,
            'especialidad' => $this->specialty,
            'inactivo' => $this->isActive,
            'obliga_mipres' => $this->requiresMipres,
        ];
    }

}