<?php

namespace App\Whatsapp\Domain;
use Twilio\Rest\Client;
class WhatsappClient
{
    private Client $client;

    public function __construct()
    {
        $sid = getenv('TWILIO_SID');
        $token = getenv('TWILIO_AUTH_TOKEN');
        $this->client = new Client($sid, $token);
    }
    public function getClient(): Client
    {
        return $this->client;
    }
    public function getSid(): string
    {
        return getenv('TWILIO_SID');
    }
    public function getToken(): string
    {
        return getenv('TWILIO_AUTH_TOKEN');
    }
    public function getBasicAuth(): string
    {
        return base64_encode($this->getSid() . ':' . $this->getToken());
    }
}