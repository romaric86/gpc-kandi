<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            /*
            |--------------------------------------------------------------------------
            | 1️⃣ Données de référence (base du système)
            |--------------------------------------------------------------------------
            */
            CategorieSeeder::class,
            ServiceSeeder::class,
            FamilleArticleSeeder::class,
            ParametreSeeder::class,
            ExerciceSeeder::class,
            FournisseurSeeder::class,

            /*
            |--------------------------------------------------------------------------
            | 2️⃣ Données dépendantes
            |--------------------------------------------------------------------------
            */
            UserSeeder::class,
        ]);
    }
}
