<?php

namespace Database\Seeders;

use App\Models\Fournisseur;
use Illuminate\Database\Seeder;

class FournisseurSeeder extends Seeder
{
    public function run(): void
    {
        $fournisseurs = [
            [
                'raison_sociale' => 'Station SONACOP Kandi',
                'telephone' => '+229 95 00 00 01',
                'adresse' => 'Kandi Centre',
                'type' => 'carburant',
                'ville' => 'Kandi',
                'is_active' => true,
            ],
            [
                'raison_sociale' => 'Papeterie du Nord',
                'telephone' => '+229 95 00 00 02',
                'adresse' => 'Parakou',
                'type' => 'fournitures',
                'ville' => 'Parakou',
                'is_active' => true,
            ],
            [
                'raison_sociale' => 'InfoTech Bénin',
                'telephone' => '+229 95 00 00 03',
                'adresse' => 'Cotonou',
                'type' => 'mixte',
                'ville' => 'Cotonou',
                'is_active' => true,
            ],
        ];

        foreach ($fournisseurs as $f) {
            Fournisseur::firstOrCreate(
                ['raison_sociale' => $f['raison_sociale']],
                $f
            );
        }
    }
}

