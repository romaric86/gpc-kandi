<?php

namespace App\Models;

use App\Enums\NiveauAlerteEnum;
use App\Enums\TypeAlerteEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alerte extends Model
{
    use HasFactory;

    protected $fillable = [
        'type', 'message', 'niveau', 'is_read', 'data',
    ];

    protected $casts = [
        'type' => TypeAlerteEnum::class,
        'niveau' => NiveauAlerteEnum::class,
        'is_read' => 'boolean',
        'data' => 'json',
    ];

    // ── Scopes ──
    public function scopeNonLue($query)
    {
        return $query->where('is_read', false);
    }

    public function scopeParType($query, TypeAlerteEnum $type)
    {
        return $query->where('type', $type);
    }

    public function scopeCritique($query)
    {
        return $query->whereIn('niveau', [NiveauAlerteEnum::URGENT, NiveauAlerteEnum::CRITICAL]);
    }

    // ── Helper ──
    public static function creer(
        TypeAlerteEnum $type,
        string $message,
        NiveauAlerteEnum $niveau = NiveauAlerteEnum::INFO,
        ?array $data = null
    ): static {
        return static::create([
            'type' => $type,
            'message' => $message,
            'niveau' => $niveau,
            'data' => $data,
        ]);
    }
}

