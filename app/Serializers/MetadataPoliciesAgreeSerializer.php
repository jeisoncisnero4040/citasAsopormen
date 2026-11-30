<?php

namespace App\Serializers;

use App\Domain\MetadataPoliciesAccepted;
use App\Domain\Code;
use App\Domain\Date;
use App\Domain\Ip;

class MetadataPoliciesAgreeSerializer
{
    private const USER_AGENT_MAX_LENGTH = 40;

    public static function serialize(MetadataPoliciesAccepted $metadata): array
    {
        $data = [
            'id_politica' => $metadata->getPolicieId()->getCode(),
            'id_mensaje' => $metadata->getMessageSid()?->getCode(),
            'ip_aceptacion' => $metadata->getIp()?->getIp(),
            'user_agent' => self::truncateUserAgent($metadata->getUserAgent()?->getCode()),
            'proveedor' => $metadata->getProvider(),
        ];
        // Sin fecha se omite la columna para que la BD aplique su DEFAULT (la columna es NOT NULL)
        if ($metadata->getDate()) {
            $data['fecha'] = $metadata->getDate()->getFullDate();
        }
        return $data;
    }
    private static function truncateUserAgent(?string $userAgent): ?string
    {
        return $userAgent === null ? null : mb_substr($userAgent, 0, self::USER_AGENT_MAX_LENGTH);
    }
    public static function unserialize(array $data): MetadataPoliciesAccepted
    {
        return new MetadataPoliciesAccepted(
            PolicieId: new Code($data['id_politica']),
            date: isset($data['fecha']) ? Date::create($data['fecha']) : null,
            provider: $data['proveedor'] ?? 'TWILLIO',
            ip: isset($data['ip_aceptacion']) ? new Ip($data['ip_aceptacion']) : null,
            userAgent: isset($data['user_agent']) ? new Code($data['user_agent']) : null,
            messageSid: isset($data['id_mensaje']) ? new Code($data['id_mensaje']) : null
        );
    }
}
