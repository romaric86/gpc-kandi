<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1) Sécuriser: si code est NULL ou vide -> générer un code unique SRV{id}
        DB::statement("
            UPDATE services
            SET code = CONCAT('SRV', id)
            WHERE code IS NULL OR code = ''
        ");

        // 2) Sécuriser: si doublons existent -> rendre uniques en ajoutant suffix id
        // Exemple: DAF, DAF -> DAF2 (id=2)
        $dups = DB::select("
            SELECT code
            FROM services
            GROUP BY code
            HAVING COUNT(*) > 1
        ");

        foreach ($dups as $dup) {
            $code = $dup->code;

            $rows = DB::select("
                SELECT id, code
                FROM services
                WHERE code = ?
                ORDER BY id ASC
            ", [$code]);

            // garder le premier tel quel, suffixer les suivants
            $keepFirst = true;
            foreach ($rows as $row) {
                if ($keepFirst) {
                    $keepFirst = false;
                    continue;
                }

                DB::table('services')
                    ->where('id', $row->id)
                    ->update(['code' => $code . $row->id]);
            }
        }

        // 3) Ajouter l’index UNIQUE sur services.code si pas déjà présent
        $indexes = collect(DB::select("SHOW INDEX FROM services"))
            ->pluck('Key_name')
            ->unique()
            ->values();

        if (! $indexes->contains('services_code_unique')) {
            Schema::table('services', function (Blueprint $table) {
                $table->unique('code', 'services_code_unique');
            });
        }
    }

    public function down(): void
    {
        // Retirer l’index UNIQUE si existant
        Schema::table('services', function (Blueprint $table) {
            $table->dropUnique('services_code_unique');
        });
    }
};
