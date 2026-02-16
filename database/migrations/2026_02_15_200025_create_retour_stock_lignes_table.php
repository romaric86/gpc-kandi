<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('retour_stock_lignes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('retour_stock_id')->constrained('retours_stock')->cascadeOnDelete();
            $table->foreignId('article_id')->constrained('articles')->cascadeOnUpdate()->restrictOnDelete();
            $table->unsignedInteger('quantite');
            $table->enum('etat_article', ['neuf', 'utilisable', 'deteriore'])->default('neuf');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('retour_stock_lignes');
    }
};
