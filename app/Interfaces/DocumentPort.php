<?php

namespace App\Interfaces;
use App\Domain\Document;
use App\Dtos\GetDocumentDto;

interface DocumentPort
{

    public function get(GetDocumentDto $dto): array;
}