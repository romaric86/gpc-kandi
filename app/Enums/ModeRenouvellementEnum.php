<?php

namespace App\Enums;

enum ModeRenouvellementEnum: string
{
    case AUTOMATIQUE = 'automatique';
    case MANUEL = 'manuel';
    case NON_RENOUVELABLE = 'non_renouvelable';

    public function label(): string
    {
        return match ($this) {
            self::AUTOMATIQUE => 'Automatique',
            self::MANUEL => 'Manuel',
            self::NON_RENOUVELABLE => 'Non renouvelable',
        };
    }
}

