<?php

namespace App\Models;

use App\Enums\StatutExerciceEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Exercice extends Model
{
    use HasFactory;

    protected $fillable = [
        'annee',
        'date_debut',
        'date_fin',
        'statut',
        'cloture_par',
        'date_cloture',
    ];

    protected $casts = [
        'annee' => 'integer',
        'date_debut' => 'date',
        'date_fin' => 'date',
        'date_cloture' => 'datetime',
        'statut' => StatutExerciceEnum::class,
    ];

    // ── Relations ──
    public function cloturePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cloture_par');
    }

    public function biens(): HasMany
    {
        return $this->hasMany(Bien::class);
    }

    public function dotationsCarburant(): HasMany
    {
        return $this->hasMany(DotationCarburant::class);
    }

    public function stockCarburants(): HasMany
    {
        return $this->hasMany(StockCarburant::class);
    }

    public function entreesStock(): HasMany
    {
        return $this->hasMany(EntreeStock::class);
    }

    public function sortiesStock(): HasMany
    {
        return $this->hasMany(SortieStock::class);
    }

    // ── Scopes ──
    public function scopeOuvert($query)
    {
        return $query->where('statut', StatutExerciceEnum::OUVERT);
    }

    public function scopeEnCours($query)
    {
        return $query->ouvert()->latest('annee');
    }

    // ── Helpers ──
    public function isOuvert(): bool
    {
        return $this->statut === StatutExerciceEnum::OUVERT;
    }
}

