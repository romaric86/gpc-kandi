<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->renameColumn('name', 'nom');
        });

        Schema::table('services', function (Blueprint $table) {
            if (!Schema::hasColumn('services', 'responsable')) {
                $table->string('responsable', 150)->nullable();
            }
            if (!Schema::hasColumn('services', 'localisation')) {
                $table->string('localisation', 255)->nullable();
            }
            if (!Schema::hasColumn('services', 'is_active')) {
                $table->boolean('is_active')->default(true);
            }
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn(['responsable', 'localisation', 'is_active']);
        });
        Schema::table('services', function (Blueprint $table) {
            $table->renameColumn('nom', 'name');
        });
    }
};
