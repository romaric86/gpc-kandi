<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SortieStock extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference_bon', 'date_sortie', 'service_id',
        'beneficiaire_id', 'motif', 'observation',
        'user_id', 'exercice_id',
    ];

    protected $casts = ['date_sortie' => 'date'];

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function beneficiaire(): BelongsTo
    {
        return $this->belongsTo(Personnel::class, 'beneficiaire_id');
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
        return $this->hasMany(SortieStockLigne::class);
    }

    public function retours(): HasMany
    {
        return $this->hasMany(RetourStock::class);
    }

    public function getMontantTotalAttribute(): float
    {
        return $this->lignes->sum(function ($l) {
            return $l->quantite_accordee * ($l->article->prix_unitaire_moyen ?? 0);
        });
    }

    public static function genererReference(): string
    {
        $prefix = 'BS-' . now()->format('Y') . '-';
        $dernier = static::where('reference_bon', 'like', $prefix . '%')
            ->orderByDesc('reference_bon')->value('reference_bon');
        $num = $dernier ? ((int) substr($dernier, strlen($prefix)) + 1) : 1;
        return $prefix . str_pad($num, 4, '0', STR_PAD_LEFT);
    }
}

