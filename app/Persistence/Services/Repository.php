<?php

namespace App\Persistence\Services;

use App\Exceptions\CustomExceptions\ServerErrorException;

use App\Persistence\Contracts\Executable;
use App\Persistence\Ports\DatabasePort;
use App\Persistence\Ports\MetricsPort;
use Illuminate\Support\Facades\DB;



class Repository implements DatabasePort
{
    public function __construct(private readonly MetricsPort $metrics) {}

    public function transactional(callable $transaction, string $action): int|array
    {
        try {
            DB::beginTransaction();
            $result = $transaction();
            DB::commit();

            return $result;
        } catch (\Throwable $e) {
            DB::rollBack();

            throw new ServerErrorException(
                message: $e->getMessage()
            );
        }
    }

    public function execute(string $query, array $bindings = [], string $type = 'select', string $action = 'Ejecutar consulta'): int|array
    {
        $startTime = microtime(true);

        try {
            $result = $this->sendQuery($query, $bindings, $type);

            $rows = match ($type) {
                'select'           => count($result),
                'update', 'delete' => (int) $result,
                'insert'           => 1,
                default            => 0,
            };

            $this->metrics->record($type, $action, microtime(true) - $startTime, $rows, false);

            return $result;
        } catch (\Throwable $e) {
            $this->metrics->record($type, $action, microtime(true) - $startTime, 0, true);

            throw new ServerErrorException(message: $e->getMessage() );
        }
    }

    public function executeExecutable(Executable $executable, string $type = 'select', string $action = 'Ejecutar consulta'): int|array
    {
        return $this->execute($executable->toQuery(), $executable->getBindings(), $type, $action);
    }
    public function safeDelete(callable $transaction, string $action, int $maxRows = 1): int|array
    {
        return $this->transactional(function() use ($transaction, $maxRows) {
            $result = $transaction();
            if ($result > $maxRows) {
                throw new ServerErrorException(message: "Safe delete exceeded max rows: $maxRows");
            }
            return $result;
        }, $action);
    }

    private function sendQuery(string $query, array $bindings, string $type): int|array
    {
        return match ($type) {
            'select' => DB::select($query, $bindings),
            'insert' => $this->executeInsert($query, $bindings),
            'update' => DB::update($query, $bindings),
            'delete' => DB::delete($query, $bindings),
            default  => throw new ServerErrorException("Tipo de consulta no válido: $type", 500),
        };
    }
    private function executeInsert(string $query, array $bindings): int
    {
        DB::insert($query, $bindings);
        return (int) DB::getPdo()->lastInsertId();
    }
}
