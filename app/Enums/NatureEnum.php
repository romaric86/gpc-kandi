<?php

namespace App\Enums;

enum NatureEnum: string
{
    case MATERIEL = 'materiel';
    case IMMATERIEL = 'immateriel';
    case MOTORISE = 'motorise';

    public function label(): string
    {
        return match ($this) {
            self::MATERIEL => 'Matériel',
            self::IMMATERIEL => 'Immatériel',
            self::MOTORISE => 'Motorisé',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::MATERIEL => 'info',
            self::IMMATERIEL => 'warning',
            self::MOTORISE => 'success',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::MATERIEL => 'heroicon-o-cube',
            self::IMMATERIEL => 'heroicon-o-document-text',
            self::MOTORISE => 'heroicon-o-truck',
        };
    }
}

