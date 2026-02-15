<?php

namespace App\Enums;

enum TypeCompteurEnum: string
{
    case KM = 'km';
    case HEURE = 'heure';
    case AUCUN = 'aucun';

    public function label(): string
    {
        return match ($this) {
            self::KM => 'Kilomètres',
            self::HEURE => 'Heures',
            self::AUCUN => 'Aucun',
        };
    }
}

