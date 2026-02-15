<?php

namespace App\Enums;

enum StatutDemandeEnum: string
{
    case BROUILLON = 'brouillon';
    case SOUMISE = 'soumise';
    case APPROUVEE = 'approuvee';
    case REJETEE = 'rejetee';

    public function label(): string
    {
        return match ($this) {
            self::BROUILLON => 'Brouillon',
            self::SOUMISE => 'Soumise',
            self::APPROUVEE => 'Approuvée',
            self::REJETEE => 'Rejetée',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::BROUILLON => 'gray',
            self::SOUMISE => 'warning',
            self::APPROUVEE => 'success',
            self::REJETEE => 'danger',
        };
    }
}

