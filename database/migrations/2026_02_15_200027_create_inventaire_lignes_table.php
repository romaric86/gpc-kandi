<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventaire_lignes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inventaire_id')->constrained('inventaires_magasin')->cascadeOnDelete();
            $table->foreignId('article_id')->constrained('articles')->cascadeOnUpdate()->restrictOnDelete();
            $table->unsignedInteger('stock_theorique');
            $table->unsignedInteger('stock_physique');
            $table->integer('ecart');
            $table->text('justificatif')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventaire_lignes');
    }
};
