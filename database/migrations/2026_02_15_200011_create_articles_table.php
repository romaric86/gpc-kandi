<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('code_article', 30)->unique();
            $table->string('designation', 255);
            $table->foreignId('famille_id')->constrained('familles_articles')->cascadeOnUpdate()->restrictOnDelete();
            $table->string('unite_mesure', 20)->default('piece');
            $table->unsignedInteger('stock_actuel')->default(0);
            $table->unsignedInteger('stock_minimum')->default(0);
            $table->unsignedInteger('stock_maximum')->nullable();
            $table->decimal('prix_unitaire_moyen', 12, 2)->default(0)->comment('CUMP');
            $table->string('emplacement', 100)->nullable();
            $table->text('description')->nullable();
            $table->string('photo_path', 255)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('designation');
            $table->index('famille_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
