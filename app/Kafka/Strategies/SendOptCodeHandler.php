<?php

namespace App\Kafka\Strategies;
use App\Kafka\Contracts\EventHandlerStrategy;
use App\Domain\Code;
use App\Services\PoliciesDataAgreeService;
class SendOptCodeHandler implements EventHandlerStrategy
{
    public function __construct(
        private PoliciesDataAgreeService $policiesDataAgreeService
    ) {}

    public function supports(string $event): bool
    {
        return $event === 'NEW_OPT_CODE';
    }

    public function handle(array $payload): void
    {

        $data = $payload['data'];
        $id = new Code($data['id']);
        $this->policiesDataAgreeService->sendOptCode($id);
    }
}