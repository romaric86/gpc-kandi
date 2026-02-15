<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DemandeAchatLigne extends Model
{
    use HasFactory;

    protected $fillable = ['demande_achat_id', 'article_id', 'quantite_demandee'];

    protected $casts = ['quantite_demandee' => 'decimal:2'];

    public function demandeAchat(): BelongsTo
    {
        return $this->belongsTo(DemandeAchat::class);
    }

    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }
}

