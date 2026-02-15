<?php

namespace App\Models;

use App\Enums\TypePieceJointeEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class PieceJointe extends Model
{
    use HasFactory;

    protected $fillable = [
        'attachable_type', 'attachable_id', 'nom_fichier',
        'chemin', 'type_fichier', 'taille', 'user_id',
    ];

    protected $casts = [
        'type_fichier' => TypePieceJointeEnum::class,
        'taille' => 'integer',
    ];

    public function attachable(): MorphTo
    {
        return $this->morphTo();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getTailleFormatteeAttribute(): string
    {
        $bytes = $this->taille;
        if ($bytes >= 1048576) return round($bytes / 1048576, 1) . ' Mo';
        if ($bytes >= 1024) return round($bytes / 1024, 1) . ' Ko';
        return $bytes . ' o';
    }
}

