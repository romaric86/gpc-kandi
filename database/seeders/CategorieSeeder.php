<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categorie;

class CategorieSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            [
                'libelle' => 'Ordinateurs & Informatique',
                'nature' => 'materiel',
                'code' => 'INFO',
                'est_amortissable' => true,
                'duree_amortissement' => 3,
                'description' => 'PC, ordinateurs portables, accessoires, équipements informatiques.',
                'is_active' => true,
            ],
            [
                'libelle' => 'Imprimantes & Photocopieurs',
                'nature' => 'materiel',
                'code' => 'IMPR',
                'est_amortissable' => true,
                'duree_amortissement' => 3,
                'description' => 'Imprimantes, scanners, photocopieurs, multifonctions.',
                'is_active' => true,
            ],
            [
                'libelle' => 'Mobilier de bureau',
                'nature' => 'materiel',
                'code' => 'MOB',
                'est_amortissable' => true,
                'duree_amortissement' => 5,
                'description' => 'Bureaux, chaises, armoires, étagères, tables.',
                'is_active' => true,
            ],
            [
                'libelle' => 'Véhicules',
                'nature' => 'materiel',
                'code' => 'VEH',
                'est_amortissable' => true,
                'duree_amortissement' => 5,
                'description' => 'Motos, véhicules, engins roulants.',
                'is_active' => true,
            ],
            [
                'libelle' => 'Matériel électroménager',
                'nature' => 'materiel',
                'code' => 'ELEC',
                'est_amortissable' => true,
                'duree_amortissement' => 4,
                'description' => 'Réfrigérateurs, climatiseurs, ventilateurs, etc.',
                'is_active' => true,
            ],
            [
                'libelle' => 'Logiciels / Licences',
                'nature' => 'immateriel',
                'code' => 'LIC',
                'est_amortissable' => false,
                'duree_amortissement' => 1,
                'description' => 'Licences Windows, Office, antivirus, applications métiers.',
                'is_active' => true,
            ],
            [
                'libelle' => 'Abonnements & Services',
                'nature' => 'immateriel',
                'code' => 'ABO',
                'est_amortissable' => false,
                'duree_amortissement' => 1,
                'description' => 'Internet, services cloud, maintenance, hébergement.',
                'is_active' => true,
            ],
        ];

        foreach ($rows as $row) {
            Categorie::updateOrCreate(['code' => $row['code']], $row);
        }
    }
}
