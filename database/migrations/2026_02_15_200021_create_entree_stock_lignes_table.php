<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('entree_stock_lignes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entree_stock_id')->constrained('entrees_stock')->cascadeOnDelete();
            $table->foreignId('article_id')->constrained('articles')->cascadeOnUpdate()->restrictOnDelete();
            $table->unsignedInteger('quantite');
            $table->decimal('prix_unitaire', 12, 2)->default(0);
            $table->enum('etat_reception', ['conforme', 'partiel', 'non_conforme'])->default('conforme');
            $table->timestamps();

            $table->index(['entree_stock_id', 'article_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('entree_stock_lignes');
    }
};
