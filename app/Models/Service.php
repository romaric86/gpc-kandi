<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'code',
        'responsable',
        'localisation',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function (Service $service) {
            $service->code = static::normalizeOrGenerateCode($service->nom, $service->code);
        });

        static::updating(function (Service $service) {
            // Si on modifie le code manuellement, on le normalise.
            if ($service->isDirty('code') && ! empty($service->code)) {
                $service->code = static::normalizeCode($service->code);
            }
        });
    }

    private static function normalizeOrGenerateCode(?string $nom, ?string $code): string
    {
        // 1) Si code fourni -> normalisation + unicité
        if (! empty($code)) {
            $normalized = static::normalizeCode($code);
            return static::makeUniqueCode($normalized);
        }

        $nom = trim((string) $nom);

        // 2) Cas "PRMP" (un seul mot, déjà en majuscules, sans espace)
        if ($nom !== '' && strtoupper($nom) === $nom && ! str_contains($nom, ' ')) {
            $base = static::normalizeCode($nom);
            return static::makeUniqueCode($base);
        }

        // 3) Sinon : initiales intelligentes (en ignorant les mots vides)
        $stopWords = [
            'de','des','du','la','le','les','d','l',
            'et','aux','au','a','à','en','pour',
        ];

        $words = preg_split('/\s+/', Str::of($nom)->replace(['’', '\''], ' ')->toString(), -1, PREG_SPLIT_NO_EMPTY);
        $initials = '';

        foreach ($words as $w) {
            $wClean = mb_strtolower(trim($w));
            if ($wClean === '' || in_array($wClean, $stopWords, true)) {
                continue;
            }
            $initials .= mb_substr(mb_strtoupper($w), 0, 1);
        }

        // Fallback si rien (nom vide ou uniquement stopwords)
        $base = $initials !== '' ? $initials : 'SRV';

        $base = static::normalizeCode($base);
        return static::makeUniqueCode($base);
    }

    private static function normalizeCode(string $code): string
    {
        // Uppercase + garder A-Z0-9 uniquement
        $code = strtoupper(trim($code));
        $code = preg_replace('/[^A-Z0-9]/', '', $code) ?: 'SRV';
        // limite raisonnable (ta colonne est VARCHAR(30))
        return substr($code, 0, 30);
    }

    private static function makeUniqueCode(string $base): string
    {
        $code = $base;
        $i = 1;

        while (static::where('code', $code)->exists()) {
            $suffix = (string) $i;
            $maxBaseLen = max(1, 30 - strlen($suffix));
            $code = substr($base, 0, $maxBaseLen) . $suffix;
            $i++;
        }

        return $code;
    }

    // ── Relations ──
    public function biens(): HasMany
    {
        return $this->hasMany(Bien::class);
    }

    public function personnel(): HasMany
    {
        return $this->hasMany(Personnel::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function sortiesStock(): HasMany
    {
        return $this->hasMany(SortieStock::class);
    }

    // ── Scopes ──
    public function scopeActif($query)
    {
        return $query->where('is_active', true);
    }
}
