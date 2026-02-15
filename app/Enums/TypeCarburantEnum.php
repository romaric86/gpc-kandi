<?php

namespace App\Enums;

enum TypeCarburantEnum: string
{
    case ESSENCE = 'essence';
    case GASOIL = 'gasoil';
    case HUILE_MOTEUR = 'huile_moteur';

    public function label(): string
    {
        return match ($this) {
            self::ESSENCE => 'Essence',
            self::GASOIL => 'Gasoil',
            self::HUILE_MOTEUR => 'Huile moteur',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::ESSENCE => 'warning',
            self::GASOIL => 'info',
            self::HUILE_MOTEUR => 'gray',
        };
    }
}

