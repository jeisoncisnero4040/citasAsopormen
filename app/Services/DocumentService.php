<?php

namespace App\Services;
use App\Domain\Document;
use App\Dtos\GetDocumentDto;
use App\Interfaces\DocumentPort;


class DocumentService
{
    public function __construct(
        private DocumentPort $documentPort
    )
    {
    }
    /**
     * @param GetDocumentDto $dto
     * @return Document[]
     */
    public function get(GetDocumentDto $dto): array 
    {
        return $this->documentPort->get($dto);
    }
    public function find(GetDocumentDto $dto): ?Document
    {
        return $this->documentPort->get($dto)[0] ?? null;
    }
}