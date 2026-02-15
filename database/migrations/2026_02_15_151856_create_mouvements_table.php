<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mouvements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bien_id')->constrained();
            $table->foreignId('user_id')->constrained();
            $table->string('beneficiaire')->nullable();
            $table->foreignId('service_destination_id')->nullable()->constrained('services');
            $table->enum('type', ['affectation', 'retour', 'maintenance', 'inventaire']);
            $table->date('date_mouvement');
            $table->text('observation')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('mouvements'); }
};
