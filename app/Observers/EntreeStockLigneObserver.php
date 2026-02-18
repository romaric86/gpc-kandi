<?php

namespace App\Observers;

use App\Models\EntreeStockLigne;
use App\Services\StockService;
use Illuminate\Support\Facades\Log;

class EntreeStockLigneObserver
{
    public function __construct(
        private StockService $stockService
    ) {}

    public function created(EntreeStockLigne $ligne): void
    {
        try {
            // Automatiquement mettre à jour le CUMP et le stock
            $this->stockService->traiterEntreeStock($ligne);
            
            Log::info("Entrée stock traitée", [
                "article_id" => $ligne->article_id,
                "quantite" => $ligne->quantite,
                "prix_unitaire" => $ligne->prix_unitaire,
                "reference" => $ligne->entreeStock->reference_bon
            ]);
        } catch (\Exception $e) {
            Log::error("Erreur traitement entrée stock: " . $e->getMessage());
            throw $e;
        }
    }

    public function updated(EntreeStockLigne $ligne): void
    {
        // Si quantité ou prix change, recalculer
        if ($ligne->isDirty(["quantite", "prix_unitaire"])) {
            $this->created($ligne); // Retraiter
        }
    }
}
