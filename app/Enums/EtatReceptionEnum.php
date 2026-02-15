<?php

namespace App\Enums;

enum EtatReceptionEnum: string
{
    case CONFORME = 'conforme';
    case PARTIEL = 'partiel';
    case NON_CONFORME = 'non_conforme';

    public function label(): string
    {
        return match ($this) {
            self::CONFORME => 'Conforme',
            self::PARTIEL => 'Partiellement conforme',
            self::NON_CONFORME => 'Non conforme',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::CONFORME => 'success',
            self::PARTIEL => 'warning',
            self::NON_CONFORME => 'danger',
        };
    }
}

