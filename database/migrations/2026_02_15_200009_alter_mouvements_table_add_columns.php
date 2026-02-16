<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mouvements', function (Blueprint $table) {
            $table->foreignId('service_source_id')->nullable()->after('bien_id')->constrained('services')->restrictOnDelete();
            $table->text('motif')->nullable()->after('observation');
            $table->foreignId('exercice_id')->nullable()->after('motif')->constrained('exercices')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('mouvements', function (Blueprint $table) {
            $table->dropForeign(['service_source_id']);
            $table->dropForeign(['exercice_id']);
            $table->dropColumn(['service_source_id', 'motif', 'exercice_id']);
        });
    }
};
