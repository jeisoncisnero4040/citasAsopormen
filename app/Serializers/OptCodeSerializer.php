<?php

namespace App\Serializers;

use App\Domain\OptCode;
use App\Domain\Code;
use App\Domain\Date;
use App\Domain\Ttl;

class OptCodeSerializer {
    public static function serialize(OptCode $optCode): array {
        return [
            'id_politica' => $optCode->getIdPoliciesAgree()->getCode(),
            'codigo' => $optCode->getCode(),
            'fecha_envio' => $optCode->getPropagationDate()?->getFullDate(),
            'vigencia_segundos' => $optCode->getTtl()?->getSeconds(),
        ];
    }

    public static function deserialize(array $data): OptCode {
        return new OptCode(
            idPoliciesAgree: new Code($data['id_politica']),
            code: $data['codigo'] ?? null,
            propagationDate: isset($data['fecha_envio']) ? Date::create($data['fecha_envio']) : null,
            ttl: isset($data['vigencia_segundos']) ? new Ttl((int) $data['vigencia_segundos']) : null
        );
    }
}
