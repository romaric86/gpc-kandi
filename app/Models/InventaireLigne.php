<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventaireLigne extends Model
{
    use HasFactory;

    protected $fillable = [
        'inventaire_id', 'article_id', 'stock_theorique',
        'stock_physique', 'ecart', 'justificatif',
    ];

    protected $casts = [
        'stock_theorique' => 'decimal:2',
        'stock_physique' => 'decimal:2',
        'ecart' => 'decimal:2',
    ];

    public function inventaire(): BelongsTo
    {
        return $this->belongsTo(InventaireMagasin::class, 'inventaire_id');
    }

    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }

    protected static function booted(): void
    {
        static::creating(function (InventaireLigne $ligne) {
            $ligne->ecart = $ligne->stock_physique - $ligne->stock_theorique;
        });
    }
}

