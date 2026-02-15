<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SortieStockLigne extends Model
{
    use HasFactory;

    protected $fillable = [
        'sortie_stock_id', 'article_id',
        'quantite_demandee', 'quantite_accordee',
    ];

    protected $casts = [
        'quantite_demandee' => 'decimal:2',
        'quantite_accordee' => 'decimal:2',
    ];

    public function sortieStock(): BelongsTo
    {
        return $this->belongsTo(SortieStock::class);
    }

    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }
}

