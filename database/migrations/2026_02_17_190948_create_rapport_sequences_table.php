 <?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('rapport_sequences', function (Blueprint $table) {
            $table->id();

            // Type de rapport (ex: BIENS, STOCK, INVENTAIRE, etc.)
            $table->string('type', 50);

            // Année du rapport (ex: 2026)
            $table->unsignedInteger('annee');

            // Dernier numéro utilisé pour cette année
            $table->unsignedInteger('last_number')->default(0);

            $table->timestamps();

            // Un seul compteur par type et par année
            $table->unique(['type', 'annee'], 'rapport_sequences_type_annee_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rapport_sequences');
    }
};
