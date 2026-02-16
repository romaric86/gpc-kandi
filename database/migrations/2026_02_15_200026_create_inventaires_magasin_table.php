<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventaires_magasin', function (Blueprint $table) {
            $table->id();
            $table->date('date_inventaire');
            $table->string('reference_pv', 30)->nullable();
            $table->text('observation')->nullable();
            $table->enum('statut', ['en_cours', 'valide'])->default('en_cours');
            $table->foreignId('user_id')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('validateur_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('exercice_id')->nullable()->constrained('exercices')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventaires_magasin');
    }
};
