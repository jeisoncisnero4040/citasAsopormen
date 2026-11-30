<?php
namespace App\Dtos;

use App\Domain\Code;

class GetDocumentDto 
{
    public function __construct(
        private Code $code
    )
    {
    }

    public function getCode(): Code
    {
        return $this->code;
    }

}