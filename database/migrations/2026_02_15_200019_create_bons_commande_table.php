<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bons_commande', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 30)->unique();
            $table->foreignId('demande_achat_id')->nullable()->constrained('demandes_achat')->nullOnDelete();
            $table->foreignId('fournisseur_id')->constrained('fournisseurs')->cascadeOnUpdate()->restrictOnDelete();
            $table->date('date_commande');
            $table->decimal('montant_estime', 15, 2)->default(0);
            $table->enum('statut', ['emis', 'livre', 'clos'])->default('emis');
            $table->text('observation')->nullable();
            $table->foreignId('user_id')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('exercice_id')->nullable()->constrained('exercices')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bons_commande');
    }
};
