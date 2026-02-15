<?php

namespace App\Providers;

use App\Models\Bien;
use App\Models\DotationCarburant;
use App\Models\EntreeStock;
use App\Models\SortieStock;
use App\Models\StockCarburant;
use App\Models\MouvementBien;
use App\Observers\AuditObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Enregistrer l'observer d'audit sur les models critiques
        $modelsAudites = [
            Bien::class,
            DotationCarburant::class,
            StockCarburant::class,
            EntreeStock::class,
            SortieStock::class,
            MouvementBien::class,
        ];

        foreach ($modelsAudites as $model) {
            $model::observe(AuditObserver::class);
        }
    }
}
