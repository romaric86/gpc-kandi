<?php

namespace App\Models;

use App\Enums\EtatBienEnum;
use App\Enums\EtatImmatEnum;
use App\Enums\ModeRenouvellementEnum;
use App\Enums\NatureEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Bien extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code_inventaire',
        'designation',
        'categorie_id',
        'service_id',
        'marque',
        'modele',
        'numero_serie',
        'date_acquisition',
        'valeur_acquisition',
        'duree_amortissement',
        'etat',
        'date_expiration',
        'mode_renouvellement',
        'cle_licence',
        'observation',
        'exercice_id',
    ];

    protected $casts = [
        'date_acquisition' => 'date',
        'date_expiration' => 'date',
        'valeur_acquisition' => 'decimal:2',
        'duree_amortissement' => 'integer',
        'mode_renouvellement' => ModeRenouvellementEnum::class,
    ];

    // ── Relations ──
    public function categorie(): BelongsTo
    {
        return $this->belongsTo(Categorie::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function exercice(): BelongsTo
    {
        return $this->belongsTo(Exercice::class);
    }

    public function mouvements(): HasMany
    {
        return $this->hasMany(MouvementBien::class);
    }

    public function dotationsCarburant(): HasMany
    {
        return $this->hasMany(DotationCarburant::class);
    }

    public function piecesJointes(): MorphMany
    {
        return $this->morphMany(PieceJointe::class, 'attachable');
    }

    // ── Scopes ──
    public function scopeActif($query)
    {
        return $query->whereNotIn('etat', ['reforme', 'resilie']);
    }

    public function scopeMotorise($query)
    {
        return $query->whereHas('categorie', fn ($q) => $q->where('nature', NatureEnum::MOTORISE));
    }

    public function scopeImmat($query)
    {
        return $query->whereHas('categorie', fn ($q) => $q->where('nature', NatureEnum::IMMATERIEL));
    }

    public function scopeParService($query, int $serviceId)
    {
        return $query->where('service_id', $serviceId);
    }

    // ── Accessors ──
    public function getVncAttribute(): float
    {
        if (!$this->valeur_acquisition || !$this->duree_amortissement || !$this->date_acquisition) {
            return (float) ($this->valeur_acquisition ?? 0);
        }

        $annees = now()->diffInYears($this->date_acquisition);
        $amortAnnuel = $this->valeur_acquisition / $this->duree_amortissement;
        $amortCumule = min($amortAnnuel * $annees, $this->valeur_acquisition);

        return max(0, $this->valeur_acquisition - $amortCumule);
    }

    public function getAmortissementCumuleAttribute(): float
    {
        return (float) $this->valeur_acquisition - $this->vnc;
    }

    public function getAmortissementAnnuelAttribute(): float
    {
        if (!$this->valeur_acquisition || !$this->duree_amortissement) {
            return 0;
        }
        return $this->valeur_acquisition / $this->duree_amortissement;
    }

    public function getNatureAttribute(): ?NatureEnum
    {
        return $this->categorie?->nature;
    }

    public function getIsExpiringSoonAttribute(): bool
    {
        if (!$this->date_expiration) {
            return false;
        }
        return $this->date_expiration->isBetween(now(), now()->addDays(30));
    }

    // ── Helpers ──
    public function isMotorise(): bool
    {
        return $this->categorie?->isMotorise() ?? false;
    }

    public function isImmat(): bool
    {
        return $this->categorie?->isImmat() ?? false;
    }

    public function getEtatLabel(): string
    {
        if ($this->isImmat()) {
            $enum = EtatImmatEnum::tryFrom($this->etat);
            return $enum?->label() ?? $this->etat;
        }
        $enum = EtatBienEnum::tryFrom($this->etat);
        return $enum?->label() ?? $this->etat;
    }

    public function getEtatColor(): string
    {
        if ($this->isImmat()) {
            $enum = EtatImmatEnum::tryFrom($this->etat);
            return $enum?->color() ?? 'gray';
        }
        $enum = EtatBienEnum::tryFrom($this->etat);
        return $enum?->color() ?? 'gray';
    }

    /**
     * Générer le code inventaire automatiquement
     * Format: KND-[ANNÉE]-[CAT]-[NUMÉRO]
     */
    public static function genererCodeInventaire(Categorie $categorie, ?int $annee = null): string
    {
        $annee = $annee ?? now()->year;
        $prefix = "KND-{$annee}-{$categorie->code}-";

        $dernierNum = static::where('code_inventaire', 'like', $prefix . '%')
            ->withTrashed()
            ->orderByDesc('code_inventaire')
            ->value('code_inventaire');

        if ($dernierNum) {
            $num = (int) substr($dernierNum, strlen($prefix)) + 1;
        } else {
            $num = 1;
        }

        return $prefix . str_pad($num, 3, '0', STR_PAD_LEFT);
    }
}

