<?php

namespace App\Domain;

use App\Domain\Code;
use App\Enums\Sex;
use App\Enums\RH;
use App\Domain\Date;

class ClientInfo{  
    public function __construct(
        private Sex $sex,
        private Code $ocupation,
        private Code $educationLevel,
        
        private Date $birthDate,
        private ?Code $maritalStatus=null,
        private ?RH $rh=null,
        private ?int $numChildren=null,
        private ?string $placeBorn=null,
        private ?int $years= null,
        private ?int $months=null

    ){
        $this->years =$this->birthDate->getYears();
        $this->months = $this->birthDate->getMonths() ;
    }
    public function getSex(): Sex
    {
        return $this->sex;
    }
    public function getOcupation(): Code
    {
        return $this->ocupation;
    }
    public function getEducationLevel(): Code
    {
        return $this->educationLevel;
    }
    public function getBirthDate(): Date
    {
        return $this->birthDate;
    }
    public function getMaritalStatus(): ?Code
    {
        return $this->maritalStatus;
    }
    public function getRh(): ?RH
    {
        return $this->rh;
    }
    public function getNumChildren(): ?int
    {
        return $this->numChildren;
    }
    public function getPlaceBorn(): ?string
    {
        return $this->placeBorn;
    }
    public function getYears(): ?int
    {
        return $this->years;
    }

    public function getMonths(): ?int
    {
        return $this->months;
    }
    public static function fromArray(array $data): ClientInfo
    {
        return new self(
            sex: Sex::from($data['sexo']),
            ocupation: new Code($data['ocupacion']),
            educationLevel: new Code($data['escolaridad']),
            birthDate: Date::create($data['fecha_nac']),
            maritalStatus: isset($data['estado_civil']) ? new Code($data['estado_civil']) : null,
            rh: isset($data['rh']) ? RH::from($data['rh']) : null,
            numChildren: isset($data['num_hijos']) ? (int)$data['num_hijos'] : null,
            placeBorn: $data['lugar_nac'] ?? null
        );
    }
}