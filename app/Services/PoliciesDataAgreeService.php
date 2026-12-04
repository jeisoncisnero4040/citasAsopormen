<?php

namespace App\Services;
use App\Domain\OptCode;

use App\Services\ClienteService;
use App\Dtos\GetClientDto;
use App\Dtos\StartPoliciesAgreeDto;

use App\Models\ClientView;
use App\Exceptions\CustomExceptions\NotFoundException;
use App\Exceptions\CustomExceptions\BadRequestException;
use App\Interfaces\PoliciesAgreePort;
use App\Domain\PoliciesAgree;
use App\Models\UserRequesting as User;
use App\Domain\DataMsmsAgreePolicies;
use App\Domain\Phone;
use App\Domain\PhoneClient;
use App\Domain\Code;
use App\Dtos\AgreePoliciesDto;
use App\Services\QueueService;
use App\Kafka\Domain\MessageQueue;
use App\Whatsapp\Ports\WhatsappPort;
use App\Whatsapp\Domain\Message;
use App\Whatsapp\Domain\Enums\TemplatesIds;
use App\Domain\MetadataPoliciesAccepted;
use App\Domain\DataMsmOptCode;
use App\Dtos\GetPoliciesAgreeDto;

class PoliciesDataAgreeService
{
    const TOPIC = 'client-topic';
    public function __construct(
        private ClienteService $clienteService,
        private WhatsappPort $whatsapp,
        private PoliciesAgreePort $repo,
        private QueueService $queue
    ) {}

    public function start(StartPoliciesAgreeDto $dto, User $user): PoliciesAgree
    {
        $client = $this->clienteService->find(
            new GetClientDto($dto->getClientCode())
        );
        if (!$client) { throw new NotFoundException("No se encontro el cliente");}
        $existing = $this->repo->get(new GetPoliciesAgreeDto(clientCode: new Code($dto->getClientCode())));
        if ($existing) { throw new BadRequestException("Ya existe un acuerdo de politicas para este cliente");}
        $policiesAgree = PoliciesAgree::new(new Code($client->getCode()), $this->getPhone($client));

        
        $this->repo->create($policiesAgree);
        $this->publishNew($policiesAgree);
        return $policiesAgree;
    }
    public function get(GetPoliciesAgreeDto $dto): PoliciesAgree
    {
        $policiesAgree = $this->repo->get($dto);
        if (!$policiesAgree) { throw new NotFoundException("No se encontro el acuerdo de politicas");}
        $policiesAgree->setDataMessage(
            $this->whatsapp->find(code:$policiesAgree->getMetadata()->getMessageSid())
        );
        return $policiesAgree;
    }
    public function findById(Code $id): PoliciesAgree
    {
        $policiesAgree = $this->repo->findById($id);
        if (!$policiesAgree) { throw new NotFoundException("No se encontro el acuerdo de politicas");}
        return $policiesAgree;
    }
    public function PutOptCode(Code $id): PoliciesAgree
    {
        $policiesAgree = $this->repo->findById($id);
        if (!$policiesAgree) { throw new NotFoundException("No se encontro el acuerdo de politicas");}
        if ($policiesAgree->isAgreed()) { throw new BadRequestException("Las politicas ya fueron aceptadas");}
        $optCode = OptCode::new($policiesAgree->getId());
        $policiesAgree->setOptCode($optCode); 
        $metadata = MetadataPoliciesAccepted::new(new Code($policiesAgree->getId()->getCode()));
        $policiesAgree->setMetadata($metadata);
        $this->repo->update($id, $policiesAgree);
        $this->publishNewOptCode($policiesAgree);
        return $policiesAgree;
    }
    public function agree(AgreePoliciesDto $dto): PoliciesAgree
    {
        $policiesAgree = $this->repo->findById($dto->getId());
        if (!$policiesAgree) { throw new NotFoundException("No se encontro el acuerdo de politicas");}
        $policiesAgree->agree();
        $policiesAgree->getMetadata()->setIp($dto->getIpAddress());
        $policiesAgree->getMetadata()->setUserAgent($dto->getUserAgent());
        $this->repo->accept($dto->getId(), $policiesAgree);

        return $policiesAgree;
    }
    public function publishNew(PoliciesAgree $policiesAgree): void
    {
        $this->queue->publish(
            MessageQueue::create(self::TOPIC,'NEW_POLICIES_AGREE')
                        ->withData(['id' => $policiesAgree->getId()->getCode()])
        );
    }
    public function publishNewOptCode(PoliciesAgree $policiesAgree): void
    {
        $this->queue->publish(
            MessageQueue::create(self::TOPIC,'NEW_OPT_CODE')
                        ->withData(['id' => $policiesAgree->getId()->getCode()])
        );
    }



    public function sendSms(Code $id): void
    {
        $policiesAgree = $this->repo->findById($id);
        if (!$policiesAgree) { throw new NotFoundException("No se encontro el acuerdo de politicas");}
        $client = $this->clienteService->find(new GetClientDto($policiesAgree->getClientCode()->getCode()));
        if (!$client) { throw new NotFoundException("No se encontro el cliente");}
        $dataMsmsAgreePolicies = new DataMsmsAgreePolicies(
            clientName: $client->getClientName(),
            id: $policiesAgree->getId()
        );
        $message = $this->whatsapp->sendTemplate(Message::toTemplate(
            receiver: $policiesAgree->getPhone(),
            templateId: TemplatesIds::NEW_AGREE_POLICIES,
            posicionable: $dataMsmsAgreePolicies
        ));
        $metadataAccept = $policiesAgree->getMetadata();
        $metadataAccept->setSidMessage($message->getMessageSid());
        $this->repo->update($id, $policiesAgree);

    }
    public function sendOptCode(Code $id): void
    {
        $policiesAgree = $this->repo->findById($id);
        if (!$policiesAgree) { throw new NotFoundException("No se encontro el acuerdo de politicas");}
        $code = $policiesAgree->getOptCode();
        if (!$code->isGenerated()) { throw new NotFoundException("No se ha generado un codigo OTP");}
        $phone = $policiesAgree->getPhone();
        $message= $this->whatsapp->sendTemplate(Message::toTemplate(
            receiver: $phone,
            templateId: TemplatesIds::SEND_OPT_CODE,
            posicionable:new DataMsmOptCode(optCode: $code)
        ));
        $metadataAccept = $policiesAgree->getMetadata();
        $metadataAccept->setSidMessage($message->getMessageSid());
        $this->repo->update($id, $policiesAgree);
    }
    private function getPhone(ClientView $client): Phone
    {
        $phoneClient = PhoneClient::createFromBruteString($client->cel);
        return $phoneClient->getPhone1();
    }
    
}