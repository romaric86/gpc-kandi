<?php

namespace App\Enums;

enum TypeFournisseurEnum: string
{
    case FOURNITURES = 'fournitures';
    case CARBURANT = 'carburant';
    case SERVICES = 'services';
    case MIXTE = 'mixte';

    public function label(): string
    {
        return match ($this) {
            self::FOURNITURES => 'Fournitures',
            self::CARBURANT => 'Carburant',
            self::SERVICES => 'Services',
            self::MIXTE => 'Mixte',
        };
    }
}

