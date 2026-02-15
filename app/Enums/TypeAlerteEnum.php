<?php

namespace App\Enums;

enum TypeAlerteEnum: string
{
    case PATRIMOINE = 'patrimoine';
    case CARBURANT = 'carburant';
    case MAGASIN = 'magasin';
    case LICENCE = 'licence';
    case SECURITE = 'securite';

    public function label(): string
    {
        return match ($this) {
            self::PATRIMOINE => 'Patrimoine',
            self::CARBURANT => 'Carburant',
            self::MAGASIN => 'Magasin',
            self::LICENCE => 'Licence',
            self::SECURITE => 'Sécurité',
        };
    }
}

