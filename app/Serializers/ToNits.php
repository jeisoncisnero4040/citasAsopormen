<?php

namespace App\Serializers;

use App\Domain\Client;
use App\Interfaces\Serializable;
use LogicException;

class ToNits implements Serializable
{
    public function __construct(private Client $client) {}

    public function toArray(): array
    {
        $identity = $this->client->getClientID();
        $document = $identity->getDocument();
        $district = $this->client->getDistrict();
        $dv = $this->client->getDV();
        if ($document === null || $district === null || $dv === null) {
            throw new LogicException('El cliente requiere tipo de documento, municipio y dígito de verificación para serializarse.');
        }

        $name = $this->client->getClientName();
        $address = $this->client->getAddres();
        $contact = $this->client->getContactInfo();
        $phone = $contact->getPhoneClient()->getFullPhone();

        return [
            't_doc' => $document->getCode()->getCode(),
            'nit' => $identity->getCode()->getCode(),
            'dv' => (int) $dv->getCode(),
            'nom1' => $name->getFirstName(),
            'nom2' => $name->getSecondName() ?? '',
            'ape1' => $name->getLastName(),
            'ape2' => $name->getSecondLastName() ?? '',
            'nom_dir' => $name->getFullName(),
            'direcc' => $address->getAddress(),
            'barrio' => $address->getNeighborhood(),
            'ciudad' => $district->getName(),
            'telefono' => $phone,
            'regimen' => 'RÉGIMEN ORDINARIO',
            'pais' => (int) $address->getCountry()->getCode(),
            'email' => $contact->getEmail()->getEmail(),
            'celular' => $phone,
            'act_econ' => $this->client->getClientInfo()->getOcupation()->getCode(),
            'f_ingre' => $this->client->getTrazability()->getDateCreate()->getFullDate(),
        ];
    }
}
