<?php
namespace App\Domain;
use App\Exceptions\CustomExceptions\BadRequestException;

class Email{
    public function __construct(
        private string $email
    ){
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new BadRequestException("La direccion de Email es invalida");
        }
    }
    public function getEmail(): string{
        return $this->email;
    }
}