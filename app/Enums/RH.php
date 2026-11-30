<?php
namespace App\Enums;

enum RH: string
{
    case  APOSITIVO = 'A+';
    case ANEGATIVO = 'A-';
    case BPOSITIVO = 'B+';
    case BNEGATIVO = 'B-';
    case OPOSITIVO = 'O+';
    case ONEGATIVO = 'O-';
    case ABPOSITIVO = 'AB+';
    case ABNEGATIVO = 'AB-';
}