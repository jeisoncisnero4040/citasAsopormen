<?php

namespace App\Interfaces;


use App\Domain\PoliciesAgree;
use App\Domain\Code;
use App\Dtos\GetPoliciesAgreeDto;

interface PoliciesAgreePort
{
    public function create(PoliciesAgree $policiesAgree): void;
    public function findById(Code $id): ?PoliciesAgree;
    public function update(Code $id, PoliciesAgree $policiesAgree): void;
    public function accept(Code $id, PoliciesAgree $policiesAgree): void;
    public function get(GetPoliciesAgreeDto $dto): ?PoliciesAgree;
}