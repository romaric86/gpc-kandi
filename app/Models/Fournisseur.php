<?php

namespace App\Models;

use App\Enums\TypeFournisseurEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Fournisseur extends Model
{
    use HasFactory;

    protected $fillable = [
        'raison_sociale',
        'telephone',
        'adresse',
        'email',
        'ville',
        'type',
        'observation',
        'is_active',
    ];

    protected $casts = [
        'type' => TypeFournisseurEnum::class,
        'is_active' => 'boolean',
    ];

    // ── Relations ──
    public function stockCarburants(): HasMany
    {
        return $this->hasMany(StockCarburant::class);
    }

    public function entreesStock(): HasMany
    {
        return $this->hasMany(EntreeStock::class);
    }

    public function bonsCommande(): HasMany
    {
        return $this->hasMany(BonCommande::class);
    }

    // ── Scopes ──
    public function scopeActif($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeCarburant($query)
    {
        return $query->whereIn('type', [TypeFournisseurEnum::CARBURANT, TypeFournisseurEnum::MIXTE]);
    }

    public function scopeFournitures($query)
    {
        return $query->whereIn('type', [TypeFournisseurEnum::FOURNITURES, TypeFournisseurEnum::MIXTE]);
    }
}

