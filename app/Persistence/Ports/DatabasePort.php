<?php

namespace App\Persistence\Ports;

use App\Persistence\Contracts\Executable;
use stdClass;

interface DatabasePort
{
    public function execute(string $query, array $bindings, string $type, string $action): int|array;
    /**
     * @param Executable $executable
     * @param string $type
     * @param string $action
     * @return int|array<stdClass>
     */
    public function executeExecutable(Executable $executable, string $type, string $action): int|array;
    public function transactional(callable $transaction, string $action): int|array;
    public function safeDelete(callable $transaction, string $action, int $maxRows): int|array;
}
