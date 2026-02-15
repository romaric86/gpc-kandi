<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('biens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_id')->nullable()->constrained();
            $table->string('designation');
            $table->string('code_inventaire')->unique();
            $table->enum('etat', ['neuf', 'bon', 'moyen', 'panne', 'rebus'])->default('neuf');
            $table->enum('statut', ['disponible', 'affecte', 'maintenance', 'perdu'])->default('disponible');
            $table->date('date_acquisition');
            $table->decimal('valeur_acquisition', 12, 2);
            $table->json('caracteristiques_techniques')->nullable();
            $table->string('qrcode_path')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('biens'); }
};
