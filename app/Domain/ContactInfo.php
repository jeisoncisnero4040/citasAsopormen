<?php

namespace App\Domain;
use App\Domain\Email;
use App\Domain\PhoneClient;

class ContactInfo{
    public function __construct(
        private Email $email,
        private PhoneClient $phoneClient
    ){
    }

    public function getEmail(): Email{
        return $this->email;
    }

    public function getPhoneClient(): PhoneClient{
        return $this->phoneClient;
    }
    public static function fromArray(array $data): ContactInfo{
        return new self(
            email: new Email($data['email']??'sincorreo@gmail.com'),
            phoneClient: PhoneClient::createFromBruteString($data['contacto'])
        );
    }
}