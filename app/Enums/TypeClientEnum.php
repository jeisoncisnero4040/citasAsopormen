<?php

namespace App\Enums;

enum TypeClientEnum: string
{
    case Cotizante = 'Cotizante';
    case Beneficiario = 'Beneficiario';
    case Particular = 'Particular';
}