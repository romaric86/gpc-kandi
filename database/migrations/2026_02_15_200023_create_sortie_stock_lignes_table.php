<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sortie_stock_lignes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sortie_stock_id')->constrained('sorties_stock')->cascadeOnDelete();
            $table->foreignId('article_id')->constrained('articles')->cascadeOnUpdate()->restrictOnDelete();
            $table->unsignedInteger('quantite_demandee');
            $table->unsignedInteger('quantite_accordee');
            $table->timestamps();

            $table->index(['sortie_stock_id', 'article_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sortie_stock_lignes');
    }
};
