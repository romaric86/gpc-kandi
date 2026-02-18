<?php

namespace App\Providers;

use App\Models\Bien;
use App\Models\DotationCarburant;
use App\Models\EntreeStock;
use App\Models\SortieStock;
use App\Models\StockCarburant;
use App\Models\MouvementBien;
use App\Models\Article;
use App\Models\EntreeStockLigne;
use App\Models\SortieStockLigne;
use App\Observers\AuditObserver;
use App\Observers\ArticleObserver;
use App\Observers\EntreeStockLigneObserver;
use App\Observers\SortieStockLigneObserver;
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

        // Nouveaux observers Magasin (automatisation CUMP + alertes)
        Article::observe(ArticleObserver::class);
        EntreeStockLigne::observe(EntreeStockLigneObserver::class);
        SortieStockLigne::observe(SortieStockLigneObserver::class);
    }
}
