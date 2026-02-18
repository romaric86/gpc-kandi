<?php

namespace App\Services;

use App\Models\Article;
use App\Models\EntreeStockLigne;
use App\Models\SortieStockLigne;
use App\Models\RetourStockLigne;
use App\Enums\EtatArticleRetourEnum;
use Illuminate\Support\Facades\DB;
use Exception;

class StockService
{
    public function traiterEntreeStock(EntreeStockLigne $ligne): void
    {
        DB::transaction(function () use ($ligne) {
            $article = $ligne->article;
            $article->recalculerCUMP($ligne->quantite, $ligne->prix_unitaire);
        });
    }

    public function traiterSortieStock(SortieStockLigne $ligne): void
    {
        DB::transaction(function () use ($ligne) {
            $article = $ligne->article;
            
            if ($article->stock_actuel < $ligne->quantite_accordee) {
                throw new Exception(
                    "Stock insuffisant pour {$article->designation}. " .
                    "Disponible: {$article->stock_actuel}, Demandé: {$ligne->quantite_accordee}"
                );
            }

            $article->decrement("stock_actuel", $ligne->quantite_accordee);
        });
    }

    public function valorisationStock(): array
    {
        $articles = Article::actif()->get();
        
        return [
            "nombre_articles" => $articles->count(),
            "valeur_totale" => $articles->sum("valeur_stock"),
            "articles_critiques" => $articles->where("statut_stock", "critique")->count(),
            "articles_rupture" => $articles->where("statut_stock", "rupture")->count(),
        ];
    }
}
