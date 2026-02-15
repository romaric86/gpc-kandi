<?php

namespace App\Enums;

enum EtatBienEnum: string
{
    case BON = 'bon';
    case MOYEN = 'moyen';
    case MAUVAIS = 'mauvais';
    case REFORME = 'reforme';

    public function label(): string
    {
        return match ($this) {
            self::BON => 'Bon',
            self::MOYEN => 'Moyen',
            self::MAUVAIS => 'Mauvais',
            self::REFORME => 'Réformé',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::BON => 'success',
            self::MOYEN => 'warning',
            self::MAUVAIS => 'danger',
            self::REFORME => 'gray',
        };
    }
}

