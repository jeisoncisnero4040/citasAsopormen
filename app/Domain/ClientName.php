<?php
namespace App\Domain;

class ClientName{
    public function __construct(
        private string $firstName,
        private ?string $secondName,
        private string $lastName,
        private ?string $secondLastName
    ){}

    public function getFirstName(): string
    {
        return $this->firstName;
    }

    public function setFirstName(string $firstName): void
    {
        $this->firstName = $firstName;
    }

    public function getSecondName(): ?string
    {
        return $this->secondName;
    }

    public function setSecondName(?string $secondName): void
    {
        $this->secondName = $secondName;
    }

    public function getLastName(): string
    {
        return $this->lastName;
    }

    public function setLastName(string $lastName): void
    {
        $this->lastName = $lastName;
    }

    public function getSecondLastName(): ?string
    {
        return $this->secondLastName;
    }

    public function setSecondLastName(?string $secondLastName): void
    {
        $this->secondLastName = $secondLastName;
    }
    public function getFullName(): string
    {
        $fullName = $this->firstName;
        if ($this->secondName) {
            $fullName .= ' ' . $this->secondName;
        }
        $fullName .= ' ' . $this->lastName;
        if ($this->secondLastName) {
            $fullName .= ' ' . $this->secondLastName;
        }
        return $fullName;
    }
    public static function fromArray(array $data): ClientName
    {
        return new ClientName(
            firstName: $data['primer_nombre'],
            secondName: $data['segundo_nombre'] ?? null,
            lastName: $data['primer_apellido'],
            secondLastName: $data['segundo_apellido'] ?? null
        );
    }

}