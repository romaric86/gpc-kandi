<?php

namespace App\Models;

use App\Enums\StatutDemandeEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class DemandeAchat extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference', 'date_demande', 'motif', 'demandeur_id',
        'statut', 'validateur_id', 'date_validation',
        'observation', 'exercice_id',
    ];

    protected $casts = [
        'date_demande' => 'date',
        'date_validation' => 'datetime',
        'statut' => StatutDemandeEnum::class,
    ];

    public function demandeur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'demandeur_id');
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
        return $this->hasMany(DemandeAchatLigne::class);
    }

    public function bonCommande(): HasOne
    {
        return $this->hasOne(BonCommande::class);
    }

    public static function genererReference(): string
    {
        $prefix = 'DA-' . now()->format('Y') . '-';
        $dernier = static::where('reference', 'like', $prefix . '%')
            ->orderByDesc('reference')->value('reference');
        $num = $dernier ? ((int) substr($dernier, strlen($prefix)) + 1) : 1;
        return $prefix . str_pad($num, 4, '0', STR_PAD_LEFT);
    }
}

