<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dotations_carburant', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bien_id')->constrained('biens')->cascadeOnUpdate()->restrictOnDelete();
            $table->decimal('quantite', 10, 2);
            $table->enum('type_carburant', ['essence', 'gasoil', 'huile_moteur']);
            $table->date('date_dotation');
            $table->unsignedInteger('kilometrage')->nullable()->comment('Pour VEH/MOTO');
            $table->unsignedInteger('compteur_horaire')->nullable()->comment('Pour GE/ENGIN');
            $table->decimal('heures_utilisation', 6, 2)->nullable()->comment('Estimation si pas de compteur');
            $table->foreignId('personnel_id')->constrained('personnel')->cascadeOnUpdate()->restrictOnDelete();
            $table->text('observation')->nullable();
            $table->foreignId('user_id')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('exercice_id')->nullable()->constrained('exercices')->nullOnDelete();
            $table->timestamps();

            $table->index(['bien_id', 'date_dotation']);
            $table->index('exercice_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dotations_carburant');
    }
};
