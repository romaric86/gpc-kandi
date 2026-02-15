<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@gpc-kandi.bj'],
            [
                'nom' => 'Administrateur',
                'prenom' => 'GPC',
                'password' => Hash::make('Admin@2026'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        User::firstOrCreate(
            ['email' => 'patrimoine@gpc-kandi.bj'],
            [
                'nom' => 'Patrimoine',
                'prenom' => 'Gestionnaire',
                'password' => Hash::make('Patrimoine@2026'),
                'role' => 'gestionnaire_patrimoine',
                'is_active' => true,
            ]
        );

        User::firstOrCreate(
            ['email' => 'carburant@gpc-kandi.bj'],
            [
                'nom' => 'Carburant',
                'prenom' => 'Gestionnaire',
                'password' => Hash::make('Carburant@2026'),
                'role' => 'gestionnaire_carburant',
                'is_active' => true,
            ]
        );

        User::firstOrCreate(
            ['email' => 'magasin@gpc-kandi.bj'],
            [
                'nom' => 'Magasinier',
                'prenom' => 'GPC',
                'password' => Hash::make('Magasin@2026'),
                'role' => 'magasinier',
                'is_active' => true,
            ]
        );
    }
}

