<?php

namespace App\Persistence\Domain;

class FilterBuilder
{
    private array $sentences = [];
    private array $bindings  = [];
    private string $groupBy = '';

    public function __construct(array $sentences = [], array $bindings = [])
    {
        $this->sentences = $sentences;
        $this->bindings  = $bindings;
        $this->groupBy   = '';
    }

    public static function create(array $sentences = [], array $bindings = []): self
    {
        return new self($sentences, $bindings);
    }

    public function withGroupBy(string $groupBy): self
    {
        $this->groupBy = $groupBy;
        return $this;
    }

    public function add(string $sentence, mixed $value = null): self
    {
        $sentence = $this->addPlaceholderSentence($sentence);
        $this->sentences[] = $sentence;

        if (!is_null($value)) {
            $this->bindings[] = $value;
        }

        return $this;
    }

    public function addBetweenDates(string $field, string $from, string $to): self
    {
        $this->sentences[] = "($field BETWEEN ? AND ?)";
        $this->bindings[]  = $from;
        $this->bindings[]  = $to;

        return $this;
    }

    public function addComplexFilter(string $sentence, array $values): self
    {
        if (!str_starts_with($sentence, '(')) {
            $sentence = '(' . $sentence;
        }
        if (!str_ends_with($sentence, ')')) {
            $sentence = $sentence . ')';
        }

        $this->sentences[] = $sentence;
        $this->bindings    = array_merge($this->bindings, $values);

        return $this;
    }

    public function addRaw(string $sentence): self
    {
        $this->sentences[] = $sentence;
        return $this;
    }
    public function addLike(string $field, string $value): self
    {
        $this->sentences[] = "($field LIKE ?)";
        $this->bindings[]  = "%$value%";

        return $this;
    }

    public function toFilter(): Filter
    {
        $sql = !empty($this->sentences)
            ? ' AND ' . implode(' AND ', $this->sentences)
            : '';

        return new Filter(query: $sql . ($this->groupBy ? ' GROUP BY ' . $this->groupBy : ''), bindings: $this->bindings);
    }

    private function addPlaceholderSentence(string $sentence): string
    {
        if (!str_contains($sentence, '?')) {
            $sentence .= ' = ?';
        }
        return $sentence;
    }
    public function addIn(string $field, array $values): self
    {
        if (empty($values)) {
            throw new \Exception('No se proporcionaron valores para el filtro IN.');
        }

        $placeholders = implode(',', array_fill(0, count($values), '?'));
        $this->sentences[] = "($field IN ($placeholders))";
        $this->bindings    = array_merge($this->bindings, $values);

        return $this;
    }
    public function addOr(string $sentence, array $values = []): self
    {
        $sentence = $this->addPlaceholderSentence($sentence);
        $this->sentences[] = "($sentence)";
        if (!empty($values)) {$this->bindings = array_merge($this->bindings, $values);}
        return $this;
    }
}
