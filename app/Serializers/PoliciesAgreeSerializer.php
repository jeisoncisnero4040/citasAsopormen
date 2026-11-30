<?php

namespace App\Serializers;

use App\Domain\PoliciesAgree;
use App\Domain\Code;
use App\Domain\Phone;
use App\Domain\Date;

class PoliciesAgreeSerializer {
    public static function serialize(PoliciesAgree $policiesAgree): array {
        return [
            'id' => $policiesAgree->getId()->getCode(),
            'codigo_cliente' => $policiesAgree->getClientCode()->getCode(),
            'aceptada' => $policiesAgree->isAgreed() ? 1 : 0,
            'celular' => $policiesAgree->getPhone()->getPhone(),
            'fecha_creacion' => $policiesAgree->getCreatedAt()->getFullDate(),
            'fecha_revocacion' => $policiesAgree->getRevokedAt()?->getFullDate(),
            'fecha_aceptacion' => $policiesAgree->getAcceptedAt()?->getFullDate(),
        ];
    }
    /** Vista publica: no expone el codigo OTP y enmascara el celular. */
    public static function toResponse(PoliciesAgree $policiesAgree): array {
        $optCode = $policiesAgree->getOptCode();
        return [
            'policie'=>$policiesAgree->toArray(),
            'otp' => $optCode?->toArray()??null,
            'metadata' => $policiesAgree->getMetadata()?->toArray()??null,
            'dataMessage' => $policiesAgree->getDataMessage()
        ];
    }
    public static function deserialize(array $data): PoliciesAgree {
        return new PoliciesAgree(
            id: new Code($data['id']),
            clientCode: new Code($data['codigo_cliente']),
            phone: new Phone($data['celular']),
            createdAt: Date::create($data['fecha_creacion']),
            agreed: (bool) $data['aceptada'],
            revokedAt: isset($data['fecha_revocacion']) ? Date::create($data['fecha_revocacion']) : null,
            acceptedAt: isset($data['fecha_aceptacion']) ? Date::create($data['fecha_aceptacion']) : null
        );
    }
}
