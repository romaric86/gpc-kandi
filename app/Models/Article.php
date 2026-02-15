<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'code_article', 'designation', 'famille_id', 'unite_mesure',
        'stock_actuel', 'stock_minimum', 'stock_maximum',
        'prix_unitaire_moyen', 'emplacement', 'description',
        'photo_path', 'is_active',
    ];

    protected $casts = [
        'stock_actuel' => 'decimal:2',
        'stock_minimum' => 'decimal:2',
        'stock_maximum' => 'decimal:2',
        'prix_unitaire_moyen' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function famille(): BelongsTo
    {
        return $this->belongsTo(FamilleArticle::class, 'famille_id');
    }

    public function entreeStockLignes(): HasMany
    {
        return $this->hasMany(EntreeStockLigne::class);
    }

    public function sortieStockLignes(): HasMany
    {
        return $this->hasMany(SortieStockLigne::class);
    }

    // ── Scopes ──
    public function scopeActif($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeEnAlerte($query)
    {
        return $query->where('is_active', true)
            ->whereColumn('stock_actuel', '<=', 'stock_minimum');
    }

    public function scopeEnRupture($query)
    {
        return $query->where('is_active', true)
            ->where('stock_actuel', '<=', 0);
    }

    // ── Helpers ──
    public function getStatutStockAttribute(): string
    {
        if ($this->stock_actuel <= 0) return 'rupture';
        if ($this->stock_actuel <= $this->stock_minimum) return 'critique';
        if ($this->stock_actuel <= ($this->stock_minimum * 2)) return 'bas';
        if ($this->stock_maximum && $this->stock_actuel > $this->stock_maximum) return 'surstockage';
        return 'ok';
    }

    public function getStatutStockColorAttribute(): string
    {
        return match ($this->statut_stock) {
            'rupture' => 'danger',
            'critique' => 'danger',
            'bas' => 'warning',
            'surstockage' => 'info',
            default => 'success',
        };
    }

    public function getValeurStockAttribute(): float
    {
        return $this->stock_actuel * $this->prix_unitaire_moyen;
    }

    /**
     * Recalculer le CUMP après une entrée en stock
     */
    public function recalculerCUMP(float $quantiteEntree, float $prixUnitaire): void
    {
        $ancienneValeur = $this->stock_actuel * $this->prix_unitaire_moyen;
        $nouvelleValeur = $quantiteEntree * $prixUnitaire;
        $nouveauStock = $this->stock_actuel + $quantiteEntree;

        $this->prix_unitaire_moyen = $nouveauStock > 0
            ? ($ancienneValeur + $nouvelleValeur) / $nouveauStock
            : $prixUnitaire;

        $this->stock_actuel = $nouveauStock;
        $this->save();
    }

    /**
     * Générer le code article automatiquement
     */
    public static function genererCodeArticle(FamilleArticle $famille): string
    {
        $prefix = "FOUR-{$famille->code}-";

        $dernier = static::where('code_article', 'like', $prefix . '%')
            ->orderByDesc('code_article')
            ->value('code_article');

        $num = $dernier ? ((int) substr($dernier, strlen($prefix)) + 1) : 1;

        return $prefix . str_pad($num, 3, '0', STR_PAD_LEFT);
    }
}

