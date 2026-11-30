<?php

namespace App\Kafka\Strategies;
use App\Kafka\Contracts\EventHandlerStrategy;
use App\Domain\Code;
use App\Services\PoliciesDataAgreeService;

class PolicieAgreeCreateHandler implements EventHandlerStrategy
{
    public function __construct(
        private PoliciesDataAgreeService $policiesDataAgreeService
    ) {}
    public function supports(string $event): bool
    {
        return $event === 'NEW_POLICIES_AGREE';
    }

    public function handle(array $payload): void{
        logger()->info('Handling NEW_POLICIES_AGREE event', ['payload' => $payload]);
        $data = $payload['data'];
        $id = new Code($data['id']);
        $this->policiesDataAgreeService->sendSms($id);
    }
}