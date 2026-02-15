<?php

namespace App\Models;

use App\Enums\TypeCarburantEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockCarburant extends Model
{
    use HasFactory;

    protected $fillable = [
        'type_carburant', 'quantite_recue', 'date_reception',
        'fournisseur_id', 'reference_bon', 'user_id', 'exercice_id',
    ];

    protected $casts = [
        'type_carburant' => TypeCarburantEnum::class,
        'quantite_recue' => 'decimal:2',
        'date_reception' => 'date',
    ];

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

    /**
     * Stock disponible par type de carburant
     */
    public static function stockDisponible(?TypeCarburantEnum $type = null): float
    {
        $totalRecu = static::query()
            ->when($type, fn ($q) => $q->where('type_carburant', $type))
            ->sum('quantite_recue');

        $totalDistribue = DotationCarburant::query()
            ->when($type, fn ($q) => $q->where('type_carburant', $type))
            ->sum('quantite');

        return max(0, $totalRecu - $totalDistribue);
    }
}

