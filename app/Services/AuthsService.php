<?php

namespace App\Services;

use App\Dtos\GetAuthsDto;
use App\Exceptions\CustomExceptions\BadRequestException;
use App\Exceptions\CustomExceptions\NotFoundException;
use App\Interfaces\AuthsInterface;
use App\Models\Auth;
use App\Models\AuthFull;
use App\Dtos\CreateAuthDto;
use App\Models\UserRequesting;
use App\Builders\AuthBuilder;
use App\Dtos\DeleteAuthsDto;
use App\Dtos\UpdateAuthsDto;
use App\Dtos\ExternalProcedureDto;
use App\Services\QueueService;
use App\Domain\Code;
use App\Services\ExternalProceduresService;
use App\Dtos\GetExrenalProcedureDto;
use App\Services\EpsService;
use App\Dtos\GetEpsDto;
use App\Models\ExternProcedure;
use App\Commands\AuthCommand;


class AuthsService extends BaseService{
    private AuthsInterface $authsRepository;
    private ClientService $clientService;
    private TarifeService $tarifeService;
    protected QueueService $queueService;   
    private ExternalProceduresService $procedures;
    private EpsService $epsService;

    public  function __construct(AuthsInterface $authsRepository,
                                ClientService $clientService,
                                TarifeService $tarifeService,
                                QueueService $queueService,
                                ExternalProceduresService $procedures,
                                EpsService $epsService

    ) {
        parent::__construct($queueService);
        $this->authsRepository = $authsRepository;
        $this->clientService = $clientService;  
        $this->tarifeService = $tarifeService;
        $this->queueService = $queueService;
        $this->procedures = $procedures;
        $this->epsService = $epsService;
    }
    /**
     * @return array<array<string, mixed>>
     */
    public function Create(CreateAuthDto $dto, UserRequesting $userRequesting): array{
        $client = $this->clientService->getByClientCode($dto->getClientCode());
        $tarife= $this->tarifeService->getTarifeByClient($client);
        $consecutive = $this->authsRepository->getConsecutive();
        $dtoGetEps = new GetEpsDto(code: Code::fromString($client->getEpsCode()));
        $eps = $this->epsService->find($dtoGetEps);
        $authsBuilder=AuthBuilder::create()
            ->withCreateAuthDto($dto)
            ->withClientView($client)
            ->withUserRequesting($userRequesting)
            ->withTarife($tarife)
            ->withConsecutive($consecutive)
            ->withEps($eps);

        $authCommands = $authsBuilder->buildMany($dto->getProcedures());
        $this->validateProceduresMipres($authCommands);
        $exampleAuthCommand = $authCommands[0];
        $authExists = $this->authsRepository->checkAuthExists($exampleAuthCommand, $eps);
        if ($authExists) {
            throw new BadRequestException("La autorización ya existe para esta EPS", 400);
        }
        $newIds = $this->authsRepository->saveMany($authCommands);
        $msm = $exampleAuthCommand->getMsmCreate(ids : $newIds);
        
        $newAuths = $this->authsRepository->getByIds($newIds);
        $this->dispatchToQueue($msm, $userRequesting);
        $groupedAuths = $this->attachSpecialtiesWithoutCollapsing($newAuths);
        $groupedAuths = collect($groupedAuths)
            ->unique('id')
            ->values()
            ->toArray();
        return $groupedAuths;
    }

    public function get(GetAuthsDto $dto): array
    {
        $auths = $this->authsRepository->get(dto: $dto);
        if(empty($auths)){
            throw new NotFoundException("No se han encontrado Autorizaciones",404);
        }
        $isByAutCodeRequest = $dto->hasAuthCode();
        $user = null;
        if ($isByAutCodeRequest) {

            $usersCode = collect($auths)
                ->map(fn($auth) => $auth->getCodeClient())
                ->unique()
                ->values()
                ->toArray();

            if (count($usersCode) > 1) {
                throw new BadRequestException(
                    "No se ha podido completar esta accion porque se ha encontrado mas de un usuario inscrito a este numero de autorizacion",
                    400
                );
            }

            if (empty($usersCode)) {
                throw new NotFoundException(
                    "No se encontró usuario para esta autorización",
                    404
                );
            }

            $user = $this->clientService->getDataClientByHistoryId([
                'historyId' => $usersCode[0]
            ]);
        }

        $group = $this->attachSpecialtiesWithoutCollapsing(authorizations: $auths);
        $group = collect($group)
            ->unique('id')
            ->values()
            ->toArray();
        return [
            'client' => $user,
            'auths' => $group
        ];
    }
    public function getAuthDetail(GetAuthsDto $dto): Array
    {
        if (empty($dto->getAuthCode()) || empty($dto->getClientCode())) {
            throw new BadRequestException(
                "El codigo de autorizacion y el cliente es obligatorio",
                400
            );
        }


        $authTrace = $this->authsRepository->getDetailAuth($dto);
        $ordersTrace = $this->authsRepository->getDetailsOrders($dto);
        $apposTrace = $this->authsRepository->getDetailApposAppos($dto);

        return AuthFull::create()
            ->withAuthTrace($authTrace)
            ->withOrdersTrace($ordersTrace)
            ->withApposTrace($apposTrace)
            ->toArray();
    }

    public function update(UpdateAuthsDto $dto, UserRequesting $userRequesting): array
    {
        if(empty($dto->getNro())) {
            throw new BadRequestException("El número de autorización es obligatorio para actualizar",400);
        }
        $dtoGet = GetAuthsDto::fromArray(['nro' => $dto->getNro()]);
        $authsToUpdate = $this->authsRepository->getCommand($dtoGet);
        if(empty($authsToUpdate)){
            throw new NotFoundException("No se han encontrado Autorizaciones para actualizar",404);
        }
        $curentAuthCode = $authsToUpdate[0]->getAuthCode();
        $newAuthCode = $dto->getAuthCode();
        $codeIsChanged = $curentAuthCode !== $newAuthCode;
        $dtoGetEps = new GetEpsDto(code: Code::fromString($dto->getCodEps()));
        $eps = $this->epsService->find($dtoGetEps);
        $procedureUpdates = [];
        foreach ($authsToUpdate as $auth) {
            $infoCup = collect($dto->getCups())->first(fn(ExternalProcedureDto $cup) => $cup->getId() === $auth->getId());
            $oldCupCode = $auth->getCupCode();
            if (!$infoCup) {
                throw new BadRequestException("No se ha encontrado información del procedimiento para la autorización con id {$auth->getId()}",400);
            }
            $auth->updateWithProcedure($dto, $codeIsChanged, $userRequesting, $infoCup);
            $dtoGetProcedure = $auth->getTarifeCode() !== null
                ? new GetExrenalProcedureDto(tarife: $auth->getTarifeCode(), code: $infoCup->getCode())
                : new GetExrenalProcedureDto(epsCode: $auth->getEpsCode(), covenantCode: $auth->getCovenantCode(), code: $infoCup->getCode());
            $procedure = $this->procedures->getProcedures($dtoGetProcedure);
            if(count($procedure) !== 1){
                throw new NotFoundException("No se ha encontrado el procedimiento externo con tarife {$auth->getTarifeCode()} y code {$infoCup->getCode()}",404);
            }
            $procedureUpdates[] = [
                'auth' => $auth,
                'procedure' => $procedure[0],
                'oldCupCode' => $oldCupCode
            ];
        } 
        $authExists = $this->authsRepository->checkAuthExists($procedureUpdates[0]['auth'], $eps);
        if ($authExists) {
            //throw new BadRequestException("La autorización ya existe para esta EPS", 400);
        }
        $this->authsRepository->updateProcedures($procedureUpdates, $curentAuthCode);

        $msm = "El usuario {$userRequesting->getUsername()} ha actualizado la autorización con numero de autorizacion {$curentAuthCode} el dia ". date("Y-m-d H:i:s");
        $this->dispatchToQueue($msm, $userRequesting);
        return $this->get($dtoGet);


    }
    public function deleteAuths(DeleteAuthsDto $dto, UserRequesting $userRequesting): void
    {
        $getDto = GetAuthsDto::fromArray([
            'authCode' => $dto->getAuthCode(),
            'clientCode' => $dto->getClientCode(),
            'nro' => $dto->getNro(),
            'id' => $dto->getId()
        ]);
        $auths = $this->authsRepository->get(dto: $getDto);
        if(empty($auths)){
            throw new NotFoundException("No se han encontrado Autorizaciones para eliminar",404);
        }
        $idsApposDeleted =$this->authsRepository->delete($auths);
        $msm = $auths[0]->deleteLog($idsApposDeleted, $userRequesting);
        $this->dispatchToQueue($msm, $userRequesting);

    }

    /**
     * @param array<Auth> $authorizations
     */
    private function attachSpecialtiesWithoutCollapsing(array $authorizations): array
    {

        $specialtiesByAuth = collect($authorizations)
            ->groupBy(fn(Auth $item) => $item->getAutoriza())
            ->map(function ($items) {
                return $items
                    ->map(fn(Auth $item) => $item->getSpecialty())
                    ->filter()
                    ->unique()
                    ->values()
                    ->all();
            });

        return collect($authorizations)
            ->map(function (Auth $item) use ($specialtiesByAuth) {
                $item->setSpecialties(
                    $specialtiesByAuth[$item->getAutoriza()] ?? []
                );
                return $item->toArray();
            })

            ->all();
    }
    /**
     * @param AuthCommand[] $auths
     * @throws BadRequestException if any auth has procedures that do not require MIPRES
     * 
     */
    private function validateProceduresMipres(array $auths): void
    {
        foreach ($auths as $auth) {
            $mipresValid = $auth->validateMipresRequirement($this->procedures);
            if (!$mipresValid) {
                throw new BadRequestException("Para la tarifa {$auth->getTarifeCode()} y el procedimiento {$auth->getCupCode()} se requiere MIPRES", 400);
            }

        }
    }
        

}