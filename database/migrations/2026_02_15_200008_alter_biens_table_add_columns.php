<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('biens', function (Blueprint $table) {
            // Renommer category_id en categorie_id pour cohérence FR
            $table->renameColumn('category_id', 'categorie_id');
        });

        Schema::table('biens', function (Blueprint $table) {
            // Ajouter les colonnes manquantes
            $table->string('marque', 100)->nullable()->after('code_inventaire');
            $table->string('modele', 100)->nullable()->after('marque');
            $table->string('numero_serie', 100)->nullable()->after('modele');
            $table->string('cle_licence', 255)->nullable()->after('numero_serie');
            $table->unsignedInteger('duree_amortissement')->nullable()->after('valeur_acquisition');
            $table->date('date_expiration')->nullable()->after('duree_amortissement');
            $table->enum('mode_renouvellement', ['automatique', 'manuel', 'non_renouvelable'])->nullable()->after('date_expiration');
            $table->text('observation')->nullable()->after('mode_renouvellement');
            $table->foreignId('exercice_id')->nullable()->after('observation')->constrained('exercices')->nullOnDelete();
        });

        // Modifier l'enum etat pour inclure les états immatériels
        Schema::table('biens', function (Blueprint $table) {
            $table->string('etat', 20)->default('bon')->change();
        });
    }

    public function down(): void
    {
        Schema::table('biens', function (Blueprint $table) {
            $table->dropForeign(['exercice_id']);
            $table->dropColumn([
                'marque', 'modele', 'numero_serie', 'cle_licence',
                'duree_amortissement', 'date_expiration', 'mode_renouvellement',
                'observation', 'exercice_id'
            ]);
            $table->renameColumn('categorie_id', 'category_id');
        });
    }
};
