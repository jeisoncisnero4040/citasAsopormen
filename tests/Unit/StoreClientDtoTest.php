<?php

namespace Tests\Unit;

use App\Domain\Code;
use App\Domain\Document;
use App\Domain\Eps;
use App\Domain\Regimen;
use App\Dtos\CreateClientDto;
use App\Dtos\StoreClientDto;
use App\Enums\ClientStatus;
use App\Mappers\ClientMapper;
use App\Mappers\StoreClientMapper;
use App\Models\District;
use App\Models\UserRequesting;
use App\Serializers\ClientPersistenceData;
use Carbon\Carbon;
use PHPUnit\Framework\TestCase;

class StoreClientDtoTest extends TestCase
{
    public function test_it_maps_the_legacy_client_request_fields(): void
    {
        $dto = $this->createDto();

        $this->assertSame(
            '3001234567-3011234567',
            $dto->getContactInfo()->getPhoneClient()->getFullPhone()
        );
        $this->assertSame('Observacion legado', $dto->getObservations()?->getObservation());
        $this->assertSame(ClientStatus::ACTIVO, $dto->getStatus());
        $this->assertSame('1990-01-01 00:00:00', $dto->getClientInfo()->getBirthDate()->getDate());
    }

    public function test_mapper_builds_client_with_resolved_dependencies(): void
    {
        $dto = $this->createDto();
        $regimen = new Regimen(1, 'Contributivo', new Code('01'), true, false);
        $eps = new Eps(new Code('1'), new Code('123'), 'EPS de prueba', $regimen);
        $document = new Document(1, new Code('CC'), 'Cédula', new Code('identidad'));
        $userRequesting = new UserRequesting('12345678', 'usuario', 1);

        $client = StoreClientMapper::toDomain(
            dto: $dto,
            eps: $eps,
            document: $document,
            regimen: $regimen,
            userRequesting: $userRequesting
        );

        $this->assertSame($document, $client->getClientID()->getDocument());
        $this->assertSame($eps, $client->getStatusAfiliation()->getEps());
        $this->assertSame($regimen, $client->getStatusAfiliation()->getRegimen());
        $this->assertSame($dto->getClientName(), $client->getClientName());
        $this->assertSame($userRequesting, $client->getTrazability()->getUser());
        $this->assertSame(ClientStatus::ACTIVO, $client->getStatus());
    }

    public function test_inactive_status_is_preserved_in_the_domain(): void
    {
        $dto = $this->createDto(['activo' => '0']);
        $regimen = new Regimen(1, 'Contributivo', new Code('01'), true, false);
        $client = StoreClientMapper::toDomain(
            dto: $dto,
            eps: new Eps(new Code('1'), new Code('123'), 'EPS de prueba', $regimen),
            document: null,
            regimen: $regimen,
            userRequesting: new UserRequesting('12345678', 'usuario', 1)
        );

        $this->assertSame(ClientStatus::INACTIVO, $dto->getStatus());
        $this->assertSame(ClientStatus::INACTIVO, $client->getStatus());
    }

    public function test_persistence_arrays_match_the_legacy_command(): void
    {
        Carbon::setTestNow('2026-01-02 12:00:00');
        try {
            $data = $this->clientData([
                'fecha_nac' => '1990-01-01 00:00:00',
                'num_hijos' => 0,
                'municipio' => '05001000',
            ]);
            $district = new District('05001000', 'Medellin', '05', '57');
            $user = new UserRequesting('12345678', 'usuario', 1);
            $regimen = new Regimen(1, 'Contributivo', new Code('01'), true, false);
            $eps = new Eps(new Code('1234567890'), new Code('123'), 'EPS de prueba', $regimen);
            $document = new Document(1, new Code('1'), 'Cédula', new Code('CC'));
            $client = StoreClientMapper::toDomain(
                StoreClientDto::fromArray($data),
                $eps,
                $document,
                $regimen,
                $user
            );
            $client->setCode(new Code('0000000001'));
            $client->setDistrict($district);
            $legacy = ClientMapper::clientDtoToClient(CreateClientDto::fromArray($data), $district, $user)
                ->setCode('0000000001')
                ->setCodeTypeDocument('1');

            $arrays = (new ClientPersistenceData($client))->toArray();
            $this->assertSame($legacy->toPersistenceArray(), $arrays['cliente']);
            $this->assertSame($legacy->toClient2Array(), $arrays['cliente2']);
            $this->assertSame($legacy->toNitsArray(), $arrays['nits']);
        } finally {
            Carbon::setTestNow();
        }
    }

    private function createDto(array $overrides = []): StoreClientDto
    {
        return StoreClientDto::fromArray($this->clientData($overrides));
    }

    private function clientData(array $overrides = []): array
    {
        return array_replace([
            'documento' => 'CC',
            'numDoc' => '12345678',
            'regimen' => '1',
            'entidad' => '1234567890',
            'convenio' => '1234567890',
            'primer_nombre' => 'Ana',
            'primer_apellido' => 'Perez',
            'pais' => '57',
            'sexo' => 'F',
            'ocupacion' => '1',
            'escolaridad' => '1',
            'fecha_nac' => '1990-01-01',
            'direccion' => 'Calle 1',
            'barrio' => 'Centro',
            'municipio' => '1',
            'contacto' => '3001234567-3011234567',
            'email' => 'ana@example.com',
            'zona' => 'URBANA',
            'a_primer_nombre' => 'Luis',
            'a_primer_apellido' => 'Perez',
            'a_contacto' => '3001234567',
            'a_parentezco' => '1',
            'tipo_usuario' => 'Cotizante',
            'observaciones' => 'Observacion legado',
            'activo' => true,
        ], $overrides);
    }

}
