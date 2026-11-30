<?php

namespace App\Domain;
use App\Exceptions\CustomExceptions\BadRequestException;

class Phone{
    public function __construct(
        private string $phone
    ){
        //inicie por 3 tenga 10 numeros y solo sea numerico
        if (!preg_match('/^3[0-9]{9}$/', $phone)) {
            throw new BadRequestException("Numero de telefono Invalido");
        }
    }
    public function getPhone(): string{
        return $this->phone;
    }
}