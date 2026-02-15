<?php

namespace App\Models;

use App\Enums\EtatArticleRetourEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RetourStockLigne extends Model
{
    use HasFactory;

    protected $fillable = [
        'retour_stock_id', 'article_id', 'quantite', 'etat_article',
    ];

    protected $casts = [
        'quantite' => 'decimal:2',
        'etat_article' => EtatArticleRetourEnum::class,
    ];

    public function retourStock(): BelongsTo
    {
        return $this->belongsTo(RetourStock::class);
    }

    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }

    public function isReintegrableAttribute(): bool
    {
        return in_array($this->etat_article, [
            EtatArticleRetourEnum::NEUF,
            EtatArticleRetourEnum::UTILISABLE,
        ]);
    }
}

