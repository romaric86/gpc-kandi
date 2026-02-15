<?php

namespace App\Enums;

enum MotifRetourEnum: string
{
    case EXCEDENT = 'excedent';
    case ERREUR = 'erreur';
    case ANNULATION = 'annulation';

    public function label(): string
    {
        return match ($this) {
            self::EXCEDENT => 'Excédent',
            self::ERREUR => 'Erreur',
            self::ANNULATION => 'Annulation de besoin',
        };
    }
}

