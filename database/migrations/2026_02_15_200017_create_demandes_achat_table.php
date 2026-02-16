<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('demandes_achat', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 30)->unique();
            $table->date('date_demande');
            $table->text('motif')->nullable();
            $table->foreignId('demandeur_id')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
            $table->enum('statut', ['brouillon', 'soumise', 'approuvee', 'rejetee'])->default('brouillon');
            $table->foreignId('validateur_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('date_validation')->nullable();
            $table->text('observation')->nullable();
            $table->foreignId('exercice_id')->nullable()->constrained('exercices')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('demandes_achat');
    }
};
