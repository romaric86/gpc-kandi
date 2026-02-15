<?php

namespace App\Enums;

enum EtatImmatEnum: string
{
    case ACTIF = 'actif';
    case EXPIRE = 'expire';
    case RESILIE = 'resilie';

    public function label(): string
    {
        return match ($this) {
            self::ACTIF => 'Actif',
            self::EXPIRE => 'Expiré',
            self::RESILIE => 'Résilié',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::ACTIF => 'success',
            self::EXPIRE => 'danger',
            self::RESILIE => 'gray',
        };
    }
}

