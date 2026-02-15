<?php

namespace App\Enums;

enum StatutInventaireEnum: string
{
    case EN_COURS = 'en_cours';
    case VALIDE = 'valide';

    public function label(): string
    {
        return match ($this) {
            self::EN_COURS => 'En cours',
            self::VALIDE => 'Validé',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::EN_COURS => 'warning',
            self::VALIDE => 'success',
        };
    }
}

