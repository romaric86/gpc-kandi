<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("UPDATE services SET code = CONCAT('SRV', id) WHERE code IS NULL OR code = ''");
    }

    public function down(): void
    {
        // Vérifier d'abord si l'index existe avant de le supprimer
        $indexExists = DB::select("SHOW INDEX FROM services WHERE Key_name = 'services_code_unique'");
        
        if (!empty($indexExists)) {
            Schema::table('services', function (Blueprint $table) {
                $table->dropUnique('services_code_unique');
            });
        }
    }
};
