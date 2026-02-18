<?php

namespace App\Observers;

use App\Models\SortieStockLigne;
use App\Services\StockService;
use Illuminate\Support\Facades\Log;

class SortieStockLigneObserver
{
    public function __construct(
        private StockService $stockService
    ) {}

    public function created(SortieStockLigne $ligne): void
    {
        try {
            $this->stockService->traiterSortieStock($ligne);
            
            Log::info("Sortie stock traitée", [
                "article_id" => $ligne->article_id,
                "quantite_accordee" => $ligne->quantite_accordee,
                "reference" => $ligne->sortieStock->reference_bon
            ]);
        } catch (\Exception $e) {
            Log::error("Erreur traitement sortie stock: " . $e->getMessage());
            throw $e;
        }
    }
}
