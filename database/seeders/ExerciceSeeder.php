<?php

namespace Database\Seeders;

use App\Models\Exercice;
use Illuminate\Database\Seeder;

class ExerciceSeeder extends Seeder
{
    public function run(): void
    {
        $annee = now()->year;

        Exercice::firstOrCreate(
            ['annee' => $annee],
            [
                'date_debut' => "{$annee}-01-01",
                'date_fin' => "{$annee}-12-31",
                'statut' => 'ouvert',
            ]
        );
    }
}

