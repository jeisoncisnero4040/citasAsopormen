<?php

namespace App\Whatsapp\Domain;

use App\Domain\Code;
use App\Domain\Date;
use App\Domain\Ip;
use App\Whatsapp\Domain\PhoneNumber;
use App\Whatsapp\Domain\TwillioChannel;
use App\Whatsapp\Domain\Enums\TemplatesIds;
use App\Whatsapp\Ports\Posicionable;
use App\Domain\Phone;
class Message {
    public function __construct(
        
        private PhoneNumber $receiver,
        private TwillioChannel $sender,
        private ?string $body = null,
        private ?TemplatesIds $templateId = null,
        private ?Posicionable $posicionable = null,
        private ?Code $messageSid=null,
        private ?Code $sid = null



    ) {}
    public function getMessageSid(): ?Code
    {
        return $this->sid;
    }
    public function getReceiver(): PhoneNumber
    {
        return $this->receiver;
    }
    
    public function getSender(): TwillioChannel
    {
        return $this->sender;
    }
    
    public function getBody(): ?string
    {
        return $this->body;
    }
    public function getTemplateId(): ?TemplatesIds
    {
        return $this->templateId;
    }
    
    public function dataPlaceholders(): ?Posicionable
    {
        return $this->posicionable;
    }
    public function setId(Code $messageSid): void
    {
        $this->sid = $messageSid;
    }
    public static function toTemplate(Phone $receiver,TemplatesIds $templateId,Posicionable $posicionable): self
    {
        return new self(
            receiver: new PhoneNumber($receiver->getPhone()),
            sender: new TwillioChannel(),
            body: null,
            templateId: $templateId,
            posicionable: $posicionable,
            messageSid: null
        );
    }
}