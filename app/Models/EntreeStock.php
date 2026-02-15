<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EntreeStock extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference_bon', 'bon_commande_id', 'date_reception',
        'fournisseur_id', 'reference_livraison', 'observation',
        'user_id', 'exercice_id',
    ];

    protected $casts = ['date_reception' => 'date'];

    public function bonCommande(): BelongsTo
    {
        return $this->belongsTo(BonCommande::class);
    }

    public function fournisseur(): BelongsTo
    {
        return $this->belongsTo(Fournisseur::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function exercice(): BelongsTo
    {
        return $this->belongsTo(Exercice::class);
    }

    public function lignes(): HasMany
    {
        return $this->hasMany(EntreeStockLigne::class);
    }

    public function getMontantTotalAttribute(): float
    {
        return $this->lignes->sum(fn ($l) => $l->quantite * $l->prix_unitaire);
    }

    public static function genererReference(): string
    {
        $prefix = 'BR-' . now()->format('Y') . '-';
        $dernier = static::where('reference_bon', 'like', $prefix . '%')
            ->orderByDesc('reference_bon')->value('reference_bon');
        $num = $dernier ? ((int) substr($dernier, strlen($prefix)) + 1) : 1;
        return $prefix . str_pad($num, 4, '0', STR_PAD_LEFT);
    }
}

