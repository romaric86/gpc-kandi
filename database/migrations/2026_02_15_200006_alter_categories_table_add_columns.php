<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            // Renommer prefixe_code en code et l'élargir
            $table->renameColumn('prefixe_code', 'code');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->string('code', 10)->unique()->change();
            // Renommer nom en libelle
            $table->renameColumn('name', 'libelle');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->string('libelle', 100)->change();
            // Ajouter les nouvelles colonnes
            $table->enum('nature', ['materiel', 'immateriel', 'motorise'])->default('materiel')->after('libelle');
            $table->enum('type_compteur', ['km', 'heure', 'aucun'])->default('aucun')->after('nature');
            // Renommer duree_amortissement_ans
            $table->renameColumn('duree_amortissement_ans', 'duree_amortissement');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->text('description')->nullable()->after('duree_amortissement');
            $table->boolean('is_active')->default(true)->after('description');
        });
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn(['nature', 'type_compteur', 'description', 'is_active']);
            $table->renameColumn('duree_amortissement', 'duree_amortissement_ans');
            $table->renameColumn('libelle', 'name');
            $table->renameColumn('code', 'prefixe_code');
        });
    }
};
