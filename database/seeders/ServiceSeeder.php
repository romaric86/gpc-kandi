<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $services = [
            ['nom' => 'Secrétariat Général', 'code' => 'SG'],
            ['nom' => 'Direction des Affaires Financières', 'code' => 'DAF'],
            ['nom' => 'Service Technique', 'code' => 'ST'],
            ['nom' => 'État Civil', 'code' => 'EC'],
            ['nom' => 'Service Informatique', 'code' => 'IT'],
            ['nom' => 'Magasin', 'code' => 'MAG'],
            ['nom' => 'Patrimoine', 'code' => 'PAT'],
            ['nom' => 'Carburant', 'code' => 'CARB'],
        ];

        foreach ($services as $s) {
            DB::table('services')->updateOrInsert(
                ['code' => $s['code']],
                [
                    'nom' => $s['nom'],
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }
}
