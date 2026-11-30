<?php

namespace App\Http\Controllers;

use App\Dtos\StoreClientDto;
use App\Requests\ClientRequest;
use App\Services\ClienteService;
use App\utils\ResponseManager;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function __construct(
        private ClienteService $clienteService,
        private ResponseManager $responseManager
    ) {}

    public function store(Request $request): JsonResponse
    {
        ClientRequest::validateDataCreateClient($request->all());
        $dto = StoreClientDto::fromArray($request->all());

        $code = $this->clienteService->store(dto: $dto, userRequesting: $this->user());

        return response()->json(
            data: $this->responseManager->created(['codigo' => $code->getCode()]),
            status: 201
        );
    }
}
