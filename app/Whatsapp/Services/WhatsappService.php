<?php
namespace App\Whatsapp\Services;

use App\Whatsapp\Ports\WhatsappPort;
use App\Whatsapp\Domain\WhatsappClient;
use App\Whatsapp\Domain\Message;
use App\Domain\Code;
use Twilio\Exceptions\RestException;


class WhatsappService implements WhatsappPort
{
    public function __construct(
        private WhatsappClient $whatsappClient = new WhatsappClient(),
        
    )
    {}
    public function send(Message $message): Message
    {
        return $message;
    }
    public function sendTemplate(Message $message): Message
    {
        $sidTemplate = $message->getTemplateId()->value;
        $to = $message->getReceiver()->__toString();
        $from = $message->getSender()->__toString();
        $dataPlaceholders = $message->dataPlaceholders()->positions();

        $payload = [
            'from' => $from,
            'contentSid' => $sidTemplate,
            'contentVariables' => json_encode($dataPlaceholders)
        ];
        $response = $this->whatsappClient->getClient()
                        ->messages
                        ->create($to,$payload);

        $message->setId(new Code($response->sid));
        return $message;
    }
    public function find(Code $code): ?array
    {

        try {
            $message = $this->whatsappClient->getClient()
                            ->messages($code->getCode())
                            ->fetch();
        } catch (RestException $e) {
            if ($e->getStatusCode() === 404) {
                return null;
            }
            throw $e;
        }

        return [
            'sid' => $message->sid,
            'from' => substr($message->from,-10) ,
            'to' => substr($message->to,-10),
            'body' => $message->body,
            'status' => $message->status,
            'dateCreated' => $message->dateCreated->format('Y-m-d H:i:s'),
        ];
    }

    
}