<?php

namespace App\Models;

use App\Enums\StatutInventaireEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InventaireMagasin extends Model
{
    use HasFactory;

    protected $fillable = [
        'date_inventaire', 'reference_pv', 'observation',
        'statut', 'user_id', 'validateur_id', 'exercice_id',
    ];

    protected $casts = [
        'date_inventaire' => 'date',
        'statut' => StatutInventaireEnum::class,
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function validateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validateur_id');
    }

    public function exercice(): BelongsTo
    {
        return $this->belongsTo(Exercice::class);
    }

    public function lignes(): HasMany
    {
        return $this->hasMany(InventaireLigne::class, 'inventaire_id');
    }

    public function getTotalEcartsAttribute(): float
    {
        return $this->lignes->sum('ecart');
    }

    public function getNbEcartsAttribute(): int
    {
        return $this->lignes->where('ecart', '!=', 0)->count();
    }
}

