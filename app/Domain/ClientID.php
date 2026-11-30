<?php

namespace App\Domain;
use App\Enums\DocumentEnum;
use App\Domain\Code;
use App\Domain\Document;
use App\Domain\ClientInfo;
use App\Exceptions\CustomExceptions\BadRequestException;
class ClientID
{
    public function __construct(private DocumentEnum $documentType, private Code $code,private ?Document $document=null)
    {
    }

    public function getDocumentType(): DocumentEnum
    {
        return $this->documentType;
    }

    public function getCode(): Code
    {
        return $this->code;
    }
    public function getDocument(): ?Document
    {
        return $this->document;
    }
    public function setDocumentType(DocumentEnum $documentType): void
    {
        $this->documentType = $documentType;
    }

    public function setCode(Code $code): void
    {
        $this->code = $code;
    }
    public function withDocument(?Document $document): self
    {
        $this->document = $document;
        return $this;
    }
    public function validateAge(ClientInfo $info): void
    {
        $years = $info->getYears();
        $months = $info->getMonths();

        if ($years === null || $months === null) {
           throw new BadRequestException("No se paso la información de edad");
        }
        if(!$this->document) {
            throw new BadRequestException("No se paso el documento");
        }

    }

    public static function fromArray(array $data): ClientID
    {
        return new ClientID(
            documentType: DocumentEnum::from($data['documento']),
            code: new Code($data['numDoc']),
        );
    }
    
}