<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            // 1. Données de référence (pas de dépendances)
            ServiceSeeder::class,
            CategorieSeeder::class,
            FamilleArticleSeeder::class,
            ParametreSeeder::class,
            ExerciceSeeder::class,
            FournisseurSeeder::class,

            // 2. Utilisateurs (dépend de services)
            UserSeeder::class,
        ]);
    }
}

