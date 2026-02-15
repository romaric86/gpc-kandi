<?php

namespace App\Models;

use App\Enums\EtatReceptionEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EntreeStockLigne extends Model
{
    use HasFactory;

    protected $fillable = [
        'entree_stock_id', 'article_id', 'quantite',
        'prix_unitaire', 'etat_reception',
    ];

    protected $casts = [
        'quantite' => 'decimal:2',
        'prix_unitaire' => 'decimal:2',
        'etat_reception' => EtatReceptionEnum::class,
    ];

    public function entreeStock(): BelongsTo
    {
        return $this->belongsTo(EntreeStock::class);
    }

    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }

    public function getMontantAttribute(): float
    {
        return $this->quantite * $this->prix_unitaire;
    }
}

