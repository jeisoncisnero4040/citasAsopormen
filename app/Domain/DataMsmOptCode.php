<?php

namespace App\Domain;
use App\Domain\OptCode;
use App\Whatsapp\Ports\Posicionable;

class DataMsmOptCode implements Posicionable {
    public function __construct(
        private readonly OptCode $optCode
    ) {}

    public function getOptCode(): OptCode {
        return $this->optCode;
    }
    public function positions(): array {
        return ["1"=>$this->optCode->getCode()];
    }
}