<?php

namespace App\Enums;

enum DocumentEnum: string
{
    case CEDULA = 'CC';
    case REGISTRO_CIVIL = 'RC';
    case TARJETA_IDENTIDAD = 'TI';
    case PASAPORTE = 'PA';
}