<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('demande_achat_lignes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('demande_achat_id')->constrained('demandes_achat')->cascadeOnDelete();
            $table->foreignId('article_id')->constrained('articles')->cascadeOnUpdate()->restrictOnDelete();
            $table->unsignedInteger('quantite_demandee');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('demande_achat_lignes');
    }
};
