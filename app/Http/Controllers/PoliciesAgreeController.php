<?php

namespace App\Http\Controllers;

use App\Domain\Code;
use App\Dtos\AgreePoliciesDto;
use App\Dtos\StartPoliciesAgreeDto;
use App\Serializers\PoliciesAgreeSerializer;
use App\Services\PoliciesDataAgreeService;
use App\utils\ResponseManager;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Dtos\GetPoliciesAgreeDto;


class PoliciesAgreeController extends Controller
{
    public function __construct(
        private PoliciesDataAgreeService $service,
        private ResponseManager $responseManager
    ) {}

    public function store(Request $request): JsonResponse
    {
        $dto = StartPoliciesAgreeDto::fromArray($request->all());
        $policiesAgree = $this->service->start($dto, $this->user());

        return response()->json(
            $this->responseManager->created(PoliciesAgreeSerializer::toResponse($policiesAgree)),
            201
        );
    }

    public function show(string $id): JsonResponse
    {
        $policiesAgree = $this->service->findById(new Code($id));

        return response()->json(
            $this->responseManager->success(PoliciesAgreeSerializer::toResponse($policiesAgree))
        );
    }
    public function get(Request $request): JsonResponse
    {
        $dto = GetPoliciesAgreeDto::fromArray($request->all());
        $policiesAgree = $this->service->get($dto);

        return response()->json(
            $this->responseManager->success(PoliciesAgreeSerializer::toResponse($policiesAgree))
        );
    }

    public function requestOptCode(string $id): JsonResponse
    {
        $policiesAgree = $this->service->PutOptCode(new Code($id));

        return response()->json(
            $this->responseManager->success(PoliciesAgreeSerializer::toResponse($policiesAgree))
        );
    }

    public function agree(Request $request, string $id): JsonResponse
    {
        $dto = AgreePoliciesDto::fromArray(
            [...$request->all(), 'id' => $id],
            (string) $request->ip(),
            (string) $request->userAgent()
        );
        $policiesAgree = $this->service->agree($dto);

        return response()->json(
            $this->responseManager->success(PoliciesAgreeSerializer::toResponse($policiesAgree))
        );
    }
}
