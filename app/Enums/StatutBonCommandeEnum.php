<?php

namespace App\Enums;

enum StatutBonCommandeEnum: string
{
    case EMIS = 'emis';
    case LIVRE = 'livre';
    case CLOS = 'clos';

    public function label(): string
    {
        return match ($this) {
            self::EMIS => 'Émis',
            self::LIVRE => 'Livré',
            self::CLOS => 'Clos',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::EMIS => 'warning',
            self::LIVRE => 'success',
            self::CLOS => 'gray',
        };
    }
}

