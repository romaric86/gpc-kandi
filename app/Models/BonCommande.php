<?php

namespace App\Models;

use App\Enums\StatutBonCommandeEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BonCommande extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference', 'demande_achat_id', 'fournisseur_id',
        'date_commande', 'montant_estime', 'statut',
        'observation', 'user_id', 'exercice_id',
    ];

    protected $casts = [
        'date_commande' => 'date',
        'montant_estime' => 'decimal:2',
        'statut' => StatutBonCommandeEnum::class,
    ];

    public function demandeAchat(): BelongsTo
    {
        return $this->belongsTo(DemandeAchat::class);
    }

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

    public function entreesStock(): HasMany
    {
        return $this->hasMany(EntreeStock::class);
    }

    public static function genererReference(): string
    {
        $prefix = 'BC-' . now()->format('Y') . '-';
        $dernier = static::where('reference', 'like', $prefix . '%')
            ->orderByDesc('reference')->value('reference');
        $num = $dernier ? ((int) substr($dernier, strlen($prefix)) + 1) : 1;
        return $prefix . str_pad($num, 4, '0', STR_PAD_LEFT);
    }
}

