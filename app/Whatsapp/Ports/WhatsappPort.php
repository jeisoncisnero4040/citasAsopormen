<?php

namespace App\Whatsapp\Ports;


use App\Whatsapp\Domain\Message;
use App\Domain\Code;


interface WhatsappPort
{
    public function send(Message $message): Message;
    public function sendTemplate(Message $message): Message;
    public function find(Code $code): ?array;
}