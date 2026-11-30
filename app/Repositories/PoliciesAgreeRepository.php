<?php

namespace App\Repositories;

use App\Domain\Code;
use App\Domain\PoliciesAgree;
use App\Exceptions\CustomExceptions\NotFoundException;
use App\Exceptions\CustomExceptions\ServerErrorException;
use App\Interfaces\PoliciesAgreePort;
use App\Persistence\Domain\QueryBuilder;
use App\Persistence\Ports\DatabasePort;
use App\Dtos\GetPoliciesAgreeDto;

class PoliciesAgreeRepository implements PoliciesAgreePort
{
    private const TABLE = 'politica_aceptacion';
    private const TABLE_OTP = 'politica_otp';
    private const TABLE_METADATA = 'politica_metadatos';

    public function __construct(
        private DatabasePort $db
    ) {}

    /** Crea la politica y sus filas de OTP y metadata en una sola transaccion. */
    public function create(PoliciesAgree $policiesAgree): void
    {
        $this->db->transactional(function () use ($policiesAgree) {
            $entities = [
                self::TABLE => $policiesAgree,
                self::TABLE_OTP => $policiesAgree->getOptCode(),
                self::TABLE_METADATA => $policiesAgree->getMetadata(),
            ];
            foreach ($entities as $table => $entity) {
                $this->db->executeExecutable(
                    QueryBuilder::create()->withInsertFromEntity($table, $entity),
                    'insert',
                    "Crear $table"
                );
            }
            return 0;
        }, 'Crear aceptacion de politicas');
    }

    public function findById(Code $id): ?PoliciesAgree
    {
        $rows = $this->db->execute(
            "SELECT p.id,
                    p.codigo_cliente,
                    p.celular,
                    p.aceptada,
                    p.fecha_creacion,
                    p.fecha_aceptacion,
                    p.fecha_revocacion,
                    o.codigo,
                    o.fecha_envio,
                    o.vigencia_segundos,
                    m.proveedor,
                    m.id_mensaje,
                    m.ip_aceptacion,
                    m.user_agent,
                    m.fecha
             FROM " . self::TABLE . " p
             LEFT JOIN " . self::TABLE_OTP . " o ON o.id_politica = p.id
             LEFT JOIN " . self::TABLE_METADATA . " m ON m.id_politica = p.id
             WHERE p.id = ?",
            [$id->getCode()],
            'select',
            'Buscar aceptacion de politicas'
        );
        if (empty($rows)) {
            return null;
        }

        return PoliciesAgree::fromBruteArray((array) $rows[0]);
    }

    public function update(Code $id, PoliciesAgree $policiesAgree): void
    {
        $found = $this->db->transactional(function () use ($id, $policiesAgree) {
            $policy = $policiesAgree->toArray();
            unset($policy['id'], $policy['codigo_cliente'], $policy['fecha_creacion']);
            if ($this->updateRow(self::TABLE, 'id', $id, $policy, 'Actualizar aceptacion de politicas') === 0) {
                return 0;
            }

            $otp = $policiesAgree->getOptCode()->toArray();
            unset($otp['id_politica']);
            $this->updateChild(self::TABLE_OTP, $id, $otp, 'Actualizar OTP de aceptacion de politicas');

            $metadata = $policiesAgree->getMetadata()->toArray();
            unset($metadata['id_politica'], $metadata['fecha']);
            $this->updateChild(self::TABLE_METADATA, $id, $metadata, 'Actualizar metadata de aceptacion de politicas');

            return 1;
        }, 'Actualizar aceptacion de politicas');

        if ($found === 0) {
            throw new NotFoundException("No se encontro el acuerdo de politicas");
        }
    }
    public function accept(Code $id, PoliciesAgree $policiesAgree): void
    {
        $this->update($id, $policiesAgree);
        $this->db->execute(
            "UPDATE cliente2 SET politicas_aceptadas = 1 WHERE codigo = ?",
            [$policiesAgree->getClientCode()->getCode()],
            'update',
            'Aceptar politicas'
        );

    }
    public function get(GetPoliciesAgreeDto $dto): ?PoliciesAgree
    {
        $query = "SELECT p.id,
                    p.codigo_cliente,
                    p.celular,
                    p.aceptada,
                    p.fecha_creacion,
                    p.fecha_aceptacion,
                    p.fecha_revocacion,
                    o.codigo,
                    o.fecha_envio,
                    o.vigencia_segundos,
                    m.proveedor,
                    m.id_mensaje,
                    m.ip_aceptacion,
                    m.user_agent,
                    m.fecha
             FROM " . self::TABLE . " p
             LEFT JOIN " . self::TABLE_OTP . " o ON o.id_politica = p.id
             LEFT JOIN " . self::TABLE_METADATA . " m ON m.id_politica = p.id
             WHERE 1=1";
        $bindings = [];
        if ($dto->getId()) {
            $query .= " AND p.id = ?";
            $bindings[] = $dto->getId()->getCode();
        }
        if ($dto->getClientCode()) {
            $query .= " AND p.codigo_cliente = ?";
            $bindings[] = $dto->getClientCode()->getCode();
        }

        $rows = $this->db->execute($query, $bindings, 'select', 'Buscar aceptacion de politicas');
        if (empty($rows)) {
            return null;
        }

        return PoliciesAgree::fromBruteArray((array) $rows[0]);
    }

    private function updateChild(string $table, Code $id, array $data, string $action): void
    {
        if ($this->updateRow($table, 'id_politica', $id, $data, $action) === 0) {
            throw new ServerErrorException(message: "La politica {$id->getCode()} no tiene registro en $table");
        }
    }

    private function updateRow(string $table, string $keyColumn, Code $id, array $data, string $action): int
    {
        $query = QueryBuilder::create()->withUpdateFromArray($table, $data);
        $query->withFilters("AND $keyColumn = ?")
              ->withBindings([...$query->getBindings(), $id->getCode()]);

        return $this->db->executeExecutable($query, 'update', $action);
    }
}
