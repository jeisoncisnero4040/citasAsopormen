<?php

namespace App\Domain;

use App\Domain\Phone;

class PhoneClient{
    public function __construct(
        private Phone $phone1,
        private ?Phone $phone2
    ){}
    public function getPhone1(): Phone{
        return $this->phone1;
    }

    public function getPhone2(): ?Phone{
        return $this->phone2;
    }
    public function getFullPhone(): string{
        $fullPhone = $this->phone1->getPhone();
        if ($this->phone2 !== null) {
            $fullPhone .= '-' . $this->phone2->getPhone();
        }
        return $fullPhone;
    }
    public static function createFromBruteString(string $bruteString): PhoneClient{
        $phones = explode('-', $bruteString);
        $phone1 = new Phone($phones[0]);
        $phone2 = isset($phones[1]) ? new Phone($phones[1]) : null;
        return new PhoneClient($phone1, $phone2);
    }
}