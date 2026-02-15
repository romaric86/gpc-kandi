<?php

namespace App\Enums;

enum EtatArticleRetourEnum: string
{
    case NEUF = 'neuf';
    case UTILISABLE = 'utilisable';
    case DETERIORE = 'deteriore';

    public function label(): string
    {
        return match ($this) {
            self::NEUF => 'Neuf',
            self::UTILISABLE => 'Utilisable',
            self::DETERIORE => 'Détérioré',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::NEUF => 'success',
            self::UTILISABLE => 'warning',
            self::DETERIORE => 'danger',
        };
    }
}

