<?php
namespace App\Whatsapp\Ports;

interface Posicionable {
    public function positions(): array;
}