<?php

namespace App\Enums;

enum RoleEnum: string
{
    case ADMIN = 'admin';
    case GESTIONNAIRE_PATRIMOINE = 'gestionnaire_patrimoine';
    case GESTIONNAIRE_CARBURANT = 'gestionnaire_carburant';
    case MAGASINIER = 'magasinier';
    case OPERATEUR = 'operateur';
    case CONSULTANT = 'consultant';

    public function label(): string
    {
        return match ($this) {
            self::ADMIN => 'Administrateur',
            self::GESTIONNAIRE_PATRIMOINE => 'Gestionnaire Patrimoine',
            self::GESTIONNAIRE_CARBURANT => 'Gestionnaire Carburant',
            self::MAGASINIER => 'Magasinier',
            self::OPERATEUR => 'Opérateur',
            self::CONSULTANT => 'Consultant',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::ADMIN => 'danger',
            self::GESTIONNAIRE_PATRIMOINE => 'success',
            self::GESTIONNAIRE_CARBURANT => 'warning',
            self::MAGASINIER => 'info',
            self::OPERATEUR => 'gray',
            self::CONSULTANT => 'primary',
        };
    }
}

