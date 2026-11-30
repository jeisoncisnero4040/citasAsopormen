<?php

namespace App\Serializers;

use App\Domain\Client;
use App\Interfaces\Serializable;
use LogicException;

class ToClient implements Serializable
{
    public function __construct(private Client $client) {}
    public function getClient(): Client
    {
        return $this->client;
    }
    public function toArray(): array
    {
        $client = $this->client;
        $district = $client->getDistrict();
        $code = $client->getCode();
        $dv = $client->getDV();
        if ($district === null || $code === null || $dv === null) {
            throw new LogicException('El cliente requiere municipio, código y dígito de verificación para serializarse.');
        }

        $identity = $client->getClientID();
        $name = $client->getClientName();
        $address = $client->getAddres();
        $info = $client->getClientInfo();
        $contact = $client->getContactInfo();
        $social = $client->getSocialInfoClient();
        $affiliation = $client->getStatusAfiliation();
        $companion = $client->getCompanion();
        $companionName = $companion->getName();
        $responsibleName = $companionName->getFullName();
        $phone = $contact->getPhoneClient()->getFullPhone();
        $companionPhone = $companion->getContactInfo()->getFullPhone();
        $identityNumber = $identity->getCode()->getCode();
        $municipalityCode = $address->getMunicipality()->getCode();
        $createdAt = $client->getTrazability()->getDateCreate()->getFullDate();
    
        return [
            'codigo' => $code->getCode(),
            'zona' => $social->getZone()->value,
            'nombre' => $name->getFullName(),
            'nit_cli' => $identityNumber,
            'direcc' => $address->getAddress(),
            'barrio' => $address->getNeighborhood(),
            'municipio' => substr($municipalityCode, 3, 5),
            'depto' => $district->getDpto(),
            'pais' => (int) $address->getCountry()->getCode(),
            'f_nacio' => $info->getBirthDate()->getFullDate(),
            'regim' => 'RÉGIMEN ORDINARIO',
            'activo' => $client->getStatus()->value,
            'ok_ent' => '0',
            'dv' => (int) $dv->getCode(),
            'ecivil' => $info->getMaritalStatus()?->getCode() ?? '',
            'carne' => $identityNumber,
            'tip_usuario' => $affiliation->getTypeClient()->value,
            'contrib' => (string) $affiliation->getRegimen()->getId(),
            'ocupacion' => $info->getOcupation()->getCode(),
            'codent' => $affiliation->getEps()->getCode()->getCode(),
            'codent2' => $affiliation->getCovenant()->getCode(),
            'sexo' => $info->getSex()->value,
            'dpto' => (int) $district->getDpto(),
            'direcc1' => $address->getAddress(),
            'pn' => $name->getFirstName(),
            'sn' => $name->getSecondName() ?? '',
            'pa' => $name->getLastName(),
            'sa' => $name->getSecondLastName() ?? '',
            'email' => $contact->getEmail()->getEmail(),
            'tip_iden' => $identity->getDocumentType()->value,
            'asesor' => $phone,
            'años' => $info->getYears(),
            'sabefirmar' => $social->canSign() ? '1' : '0',
            'telacompañante' => $companionPhone,
            'nombreresponsable' => $responsibleName,
            'parentresponsable' => $companion->getRelationship()->getCode(),
            'meses' => $info->getMonths(),
            'cedula_resp' => $companion->getCodeIdentity()?->getCode() ?? '',
            'G_poblacional' => $social->getPoblationalGroup()?->getCode() ?? '',
            'P_etnica' => $social->getEtnia()?->getCode() ?? '',
            'rh' => $info->getRh()?->value ?? '',
            'cel' => $phone,
            'acompañante' => $responsibleName,
            'tel_acompa' => $companionPhone,
            'lugarnac' => $info->getPlaceBorn() ?? '',
            'parentacompañante' => $companion->getRelationship()->getCode(),
            'cedulaacompañante' => $companion->getCodeIdentity()?->getCode() ?? '',
            'niv_academi' => $info->getEducationLevel()->getCode(),
            'n_hijos' => $info->getNumChildren(),
            'cod_ciudad' => $municipalityCode,
            'zona1' => $address->getNeighborhood(),
            'usucrea' => $client->getTrazability()->getUser()->getUsername(),
            'creado' => $createdAt,
            'fechareg' => $createdAt,
        ];
    }
}
