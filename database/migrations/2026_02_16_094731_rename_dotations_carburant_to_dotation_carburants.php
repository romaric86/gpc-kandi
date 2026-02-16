<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('dotations_carburant') && ! Schema::hasTable('dotation_carburants')) {
            Schema::rename('dotations_carburant', 'dotation_carburants');
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('dotation_carburants') && ! Schema::hasTable('dotations_carburant')) {
            Schema::rename('dotation_carburants', 'dotations_carburant');
        }
    }
};
