<?php


namespace App\Interfaces;

use App\Dtos\GetExrenalProcedureDto;
use App\Models\ExternProcedure;

interface ExternalProcedureExtrategy{
    public function support(GetExrenalProcedureDto $dto): bool;

    /**
     * @return ExternProcedure[]
     */
    public function execute(GetExrenalProcedureDto $dto): array;
}