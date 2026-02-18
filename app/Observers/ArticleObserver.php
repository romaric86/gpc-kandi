<?php

namespace App\Observers;

use App\Models\Article;
use App\Models\Alerte;
use App\Enums\TypeAlerteEnum;
use App\Enums\NiveauAlerteEnum;

class ArticleObserver
{
    public function updated(Article $article): void
    {
        if ($article->isDirty("stock_actuel")) {
            $this->verifierSeuilsStock($article);
        }
    }

    private function verifierSeuilsStock(Article $article): void
    {
        // Supprimer les anciennes alertes de cet article
        Alerte::where("type", TypeAlerteEnum::MAGASIN)
            ->whereJsonContains("data->article_id", $article->id)
            ->delete();

        // Générer nouvelles alertes selon le statut
        match ($article->statut_stock) {
            "rupture" => $this->creerAlerte($article, "Rupture de stock", NiveauAlerteEnum::CRITICAL),
            "critique" => $this->creerAlerte($article, "Stock critique", NiveauAlerteEnum::URGENT),
            "bas" => $this->creerAlerte($article, "Stock bas", NiveauAlerteEnum::WARNING),
            default => null
        };
    }

    private function creerAlerte(Article $article, string $message, NiveauAlerteEnum $niveau): void
    {
        Alerte::create([
            "type" => TypeAlerteEnum::MAGASIN,
            "message" => "{$message}: {$article->designation} ({$article->stock_actuel}/{$article->stock_minimum})",
            "niveau" => $niveau,
            "data" => [
                "article_id" => $article->id,
                "stock_actuel" => $article->stock_actuel,
                "stock_minimum" => $article->stock_minimum,
            ]
        ]);
    }
}
