<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('name', 'nom');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('prenom', 100)->nullable()->after('nom');
            $table->enum('role', [
                'admin',
                'gestionnaire_patrimoine',
                'gestionnaire_carburant',
                'magasinier',
                'operateur',
                'consultant'
            ])->default('operateur')->after('email');
            $table->foreignId('service_id')->nullable()->after('role')->constrained('services')->nullOnDelete();
            $table->boolean('is_active')->default(true)->after('service_id');
            $table->string('photo_path', 255)->nullable()->after('is_active');
            $table->timestamp('last_login_at')->nullable()->after('photo_path');
        });
    }
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['service_id']);
            $table->dropColumn(['prenom', 'role', 'service_id', 'is_active', 'photo_path', 'last_login_at']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('nom', 'name');
        });
    }
};
