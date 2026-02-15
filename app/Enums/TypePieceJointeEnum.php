<?php

namespace App\Enums;

enum TypePieceJointeEnum: string
{
    case PHOTO = 'photo';
    case FACTURE = 'facture';
    case CONTRAT = 'contrat';
    case CARTE_GRISE = 'carte_grise';
    case AUTRE = 'autre';

    public function label(): string
    {
        return match ($this) {
            self::PHOTO => 'Photo',
            self::FACTURE => 'Facture',
            self::CONTRAT => 'Contrat',
            self::CARTE_GRISE => 'Carte grise',
            self::AUTRE => 'Autre',
        };
    }
}

