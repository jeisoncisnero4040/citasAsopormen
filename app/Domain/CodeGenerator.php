<?php

namespace App\Domain;

class CodeGenerator {
    public static function generateCode(int $length=4, bool $onlyNumeric = true): string
    {
        if ($onlyNumeric) {
            $digits = '';
            for ($i = 0; $i < $length; $i++) {
                $digits .= random_int(0, 9);
            }
            return $digits;
        }
        return bin2hex(random_bytes($length));
    }
}