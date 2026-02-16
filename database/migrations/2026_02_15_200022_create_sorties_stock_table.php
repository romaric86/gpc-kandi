<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sorties_stock', function (Blueprint $table) {
            $table->id();
            $table->string('reference_bon', 30)->unique();
            $table->date('date_sortie');
            $table->foreignId('service_id')->constrained('services')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('beneficiaire_id')->constrained('personnel')->cascadeOnUpdate()->restrictOnDelete();
            $table->text('motif')->nullable();
            $table->text('observation')->nullable();
            $table->foreignId('user_id')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('exercice_id')->nullable()->constrained('exercices')->nullOnDelete();
            $table->timestamps();

            $table->index(['service_id', 'date_sortie']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sorties_stock');
    }
};
