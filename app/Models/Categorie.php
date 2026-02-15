<?php

namespace App\Models;

use App\Enums\NatureEnum;
use App\Enums\TypeCompteurEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categorie extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'libelle',
        'nature',
        'type_compteur',
        'duree_amortissement',
        'description',
        'is_active',
    ];

    protected $casts = [
        'nature' => NatureEnum::class,
        'type_compteur' => TypeCompteurEnum::class,
        'is_active' => 'boolean',
        'duree_amortissement' => 'integer',
    ];

    // ── Relations ──
    public function biens(): HasMany
    {
        return $this->hasMany(Bien::class);
    }

    // ── Scopes ──
    public function scopeActif($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeMotorise($query)
    {
        return $query->where('nature', NatureEnum::MOTORISE);
    }

    public function scopeImmat($query)
    {
        return $query->where('nature', NatureEnum::IMMATERIEL);
    }

    // ── Helpers ──
    public function isMotorise(): bool
    {
        return $this->nature === NatureEnum::MOTORISE;
    }

    public function isImmat(): bool
    {
        return $this->nature === NatureEnum::IMMATERIEL;
    }

    public function isMateriel(): bool
    {
        return $this->nature === NatureEnum::MATERIEL;
    }
}

