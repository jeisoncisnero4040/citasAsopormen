<?php
namespace App\Whatsapp\Domain;

class TwillioChannel {
    
    public function __construct(
        private ?string $channelSid = null,
    ) {
        $this->channelSid = $this->channelSid ?? getenv('TWILIO_WHATSAPP_FROM');
    }

    public function __toString(): string
    {
        return 'whatsapp:' . '+57'.$this->channelSid;
    }
    public function getChannelSid(): string
    {
        return $this->channelSid;
    }
}