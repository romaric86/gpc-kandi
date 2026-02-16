<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('retours_stock', function (Blueprint $table) {
            $table->id();
            $table->string('reference_bon', 30)->unique();
            $table->foreignId('sortie_stock_id')->constrained('sorties_stock')->cascadeOnUpdate()->restrictOnDelete();
            $table->date('date_retour');
            $table->foreignId('service_id')->constrained('services')->cascadeOnUpdate()->restrictOnDelete();
            $table->enum('motif', ['excedent', 'erreur', 'annulation'])->default('excedent');
            $table->text('observation')->nullable();
            $table->foreignId('user_id')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('retours_stock');
    }
};
