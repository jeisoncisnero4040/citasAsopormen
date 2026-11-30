<?php

namespace App\Persistence\Domain;

use App\Persistence\Contracts\Executable;
use App\Interfaces\Serializable;

class QueryBuilder implements Executable
{
    private string $baseQuery = '';
    private string $filters   = '';
    private array  $bindings  = [];

    public function __construct(string $baseQuery = '', string $filters = '')
    {
        $this->baseQuery = $baseQuery;
        $this->filters   = $filters;
    }

    public static function create(string $baseQuery = '', string $filters = ''): self
    {
        return new self($baseQuery, $filters);
    }

    public function withBaseQuery(string $baseQuery): self
    {
        $this->baseQuery = $baseQuery;
        return $this;
    }

    public function withFilters(string $filters): self
    {
        $this->filters = $filters;
        return $this;
    }

    public function withBindings(array $bindings): self
    {
        $this->bindings = $bindings;
        return $this;
    }

    public function withFilterBuilder(FilterBuilder $filterBuilder): self
    {
        $filter          = $filterBuilder->toFilter();
        $this->filters   = $filter->__toString();
        $this->bindings  = [...$this->bindings, ...$filter->getBindings()];
        return $this;
    }

    public function getBindings(): array
    {
        return $this->bindings;
    }

    public function toQuery(): string
    {
        return str_replace('{{}}', $this->filters, $this->baseQuery);
    }
    public function withInsert(string $table, array $columns, array $values): self
    {
        $columnsString = implode(', ', $columns);
        $placeholders  = implode(', ', array_fill(0, count($values), '?'));
        $this->baseQuery = "INSERT INTO {$table} ({$columnsString}) VALUES ({$placeholders})";
        $this->bindings  = $values;
        return $this;
    }
    public function withInsertFromArray(string $table, array $data): self
    {
        $columns = array_keys($data);
        $values  = array_values($data);
        return $this->withInsert($table, $columns, $values);
    }
    public function withInsertFromEntity(string $table, Serializable $entity): self
    {
        $data = $entity->toArray();
        return $this->withInsertFromArray($table, $data);
    }
    public function withUpdateFromEntity(string $table, Serializable $entity): self
    {
        $data = $entity->toArray();
        return $this->withUpdateFromArray($table, $data);
    }
    public function withUpdateFromArray(string $table, array $data): self
    {
        $columns = array_keys($data);
        $values  = array_values($data);
        return $this->withUpdate($table, $columns, $values);
    }
    public function withUpdate(string $table, array $columns, array $values): self
    {
        $setClauses = [];
        foreach ($columns as $column) {
            $setClauses[] = "{$column} = ?";
        }
        $setString = implode(', ', $setClauses);
        $this->baseQuery = "UPDATE {$table} SET {$setString} WHERE 1 = 1 {{}}";
        $this->bindings  = $values;
        return $this;
    }
    /**
     * @param string $table
     * @param array $items
     * @return QueryBuilder[]
     * @throws \Exception
     */
    public function withInsertMany(string $table,array $items,int $batchSize = 20): array {
        if (empty($items)) {
            return [];
        }
        $queries = [];
        foreach (array_chunk($items, $batchSize) as $chunk) {
            $query = new self();

            $queries[] = $query->withInsertManyChunk($table,$chunk);
        }

        return $queries;
    }
    private function withInsertManyChunk(string $table,array $items ): self {
        if (empty($items)) {
            throw new \Exception('No se proporcionaron elementos para insertar.');
        }
        $columns = array_keys($items[0]);
        $placeholders = '(' .
            implode( ', ',array_fill(0, count($columns), '?')) .')';

        $valuesPlaceholders = implode(', ', array_fill(0,count($items),$placeholders));

        $this->baseQuery ="INSERT INTO {$table} (" . implode(', ', $columns) .") VALUES {$valuesPlaceholders}";

        $this->bindings = [];

        foreach ($items as $item) {
            $this->bindings = [
                ...$this->bindings,
                ...array_values($item)
            ];
        }

        return $this;
    }
    public function withSelect(string $table, array $columns): self
    {
        $columnsString = implode(', ', $columns);
        $this->baseQuery = "SELECT {$columnsString} FROM {$table} WHERE 1 = 1 {{}}";
        $this->bindings  = [];
        return $this;
    }
    public function withDelete(string $table): self
    {
        $this->baseQuery = "DELETE FROM {$table} WHERE 1 = 1 {{}}";
        $this->bindings  = [];
        return $this;
    }
}
