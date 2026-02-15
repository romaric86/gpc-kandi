<?php

namespace App\Models;

use App\Enums\TypeCarburantEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DotationCarburant extends Model
{
    use HasFactory;

    protected $fillable = [
        'bien_id', 'quantite', 'type_carburant', 'date_dotation',
        'kilometrage', 'compteur_horaire', 'heures_utilisation',
        'personnel_id', 'observation', 'user_id', 'exercice_id',
    ];

    protected $casts = [
        'type_carburant' => TypeCarburantEnum::class,
        'quantite' => 'decimal:2',
        'date_dotation' => 'date',
        'kilometrage' => 'decimal:2',
        'compteur_horaire' => 'decimal:2',
        'heures_utilisation' => 'decimal:2',
    ];

    public function bien(): BelongsTo
    {
        return $this->belongsTo(Bien::class);
    }

    public function personnel(): BelongsTo
    {
        return $this->belongsTo(Personnel::class);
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
     * Consommation moyenne d'un engin (L/100km ou L/h)
     */
    public static function consommationMoyenne(int $bienId): ?float
    {
        $dotations = static::where('bien_id', $bienId)
            ->orderBy('date_dotation')
            ->get();

        if ($dotations->count() < 2) return null;

        $bien = Bien::with('categorie')->find($bienId);
        if (!$bien) return null;

        $typeCompteur = $bien->categorie->type_compteur?->value;

        if ($typeCompteur === 'km') {
            $kmDebut = $dotations->first()->kilometrage;
            $kmFin = $dotations->last()->kilometrage;
            $totalLitres = $dotations->sum('quantite') - $dotations->first()->quantite;
            $kmParcourus = $kmFin - $kmDebut;
            if ($kmParcourus <= 0) return null;
            return round(($totalLitres / $kmParcourus) * 100, 2);
        }

        if ($typeCompteur === 'heure') {
            $totalHeures = $dotations->sum('heures_utilisation') ?: ($dotations->last()->compteur_horaire - $dotations->first()->compteur_horaire);
            $totalLitres = $dotations->sum('quantite');
            if ($totalHeures <= 0) return null;
            return round($totalLitres / $totalHeures, 2);
        }

        return null;
    }
}

