<?php

namespace App\Enums;

enum StatutExerciceEnum: string
{
    case OUVERT = 'ouvert';
    case CLOTURE = 'cloture';

    public function label(): string
    {
        return match ($this) {
            self::OUVERT => 'Ouvert',
            self::CLOTURE => 'Clôturé',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::OUVERT => 'success',
            self::CLOTURE => 'gray',
        };
    }
}

