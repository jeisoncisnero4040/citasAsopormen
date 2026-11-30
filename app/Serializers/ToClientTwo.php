<?php

namespace App\Serializers;

use App\Domain\Client;
use App\Interfaces\Serializable;
use LogicException;

class ToClientTwo implements Serializable
{
    public function __construct(private Client $client) {}

    public function toArray(): array
    {
        $code = $this->client->getCode();
        if ($code === null) {
            throw new LogicException('El cliente requiere código para serializarse.');
        }

        $social = $this->client->getSocialInfoClient();
        $disabilityType = $social->getDisabilityType()?->getCode();
        $name = $this->client->getCompanion()->getName();

        return [
            'codigo' => $code->getCode(),
            'audio' => '0',
            'tip_discapacidad' => is_numeric($disabilityType) ? (int) $disabilityType : 0,
            'tipo_persona' => '2',
            'email_facte' => $this->client->getContactInfo()->getEmail()->getEmail(),
            'pn_responsable' => $name->getFirstName(),
            'sn_responsable' => $name->getSecondName() ?? '',
            'pa_responsable' => $name->getLastName(),
            'sa_responsable' => $name->getSecondLastName() ?? '',
            'pais_origen' => (int) $this->client->getAddres()->getCountry()->getCode(),
            'observaciones_asp' => $this->client->getObservations()?->getObservation() ?? '',
            'grupo_sisben' => $this->client->getStatusAfiliation()->getSisbenGroup()?->getCode() ?? '',
            'patch_documento_asp' => null,
            'fec_asig_prog' => $this->client->getTrazability()->getDateCreate()->getFullDate(),
            'clinico_nuevo' => $this->client->getTrazability()->isByNewSystem()? '1' : '0',
        ];
    }
}
