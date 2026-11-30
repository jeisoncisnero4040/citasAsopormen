<?php
namespace App\Domain;
use App\Domain\Code;

use App\Interfaces\Serializable;
class Document implements Serializable
{
    public function __construct(
        private int $id,
        private Code $code,
        private string $name,
        private Code $category
    )
    {

    }
    public function getId(): int
    {
        return $this->id;
    }

    public function getCode(): Code
    {
        return $this->code;
    }

    public function getName(): string
    {
        return $this->name;
    }
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'name' => $this->name,
            'category' => $this->category
        ];
    }
    public static function fromArray(array $data): self
    {
        return new self(
            id:$data['id'],
            code:new Code($data['cod']),
            name:$data['documento'],
            category:new Code($data['tipo'])
        );
    }
    
}