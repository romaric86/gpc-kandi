<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Personnel extends Model
{
    use HasFactory;

    protected $table = 'personnel';

    protected $fillable = [
        'nom', 'prenom', 'service_id', 'fonction',
        'telephone', 'email', 'is_conducteur', 'is_active',
    ];

    protected $casts = [
        'is_conducteur' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function dotationsCarburant(): HasMany
    {
        return $this->hasMany(DotationCarburant::class);
    }

    public function sortiesStock(): HasMany
    {
        return $this->hasMany(SortieStock::class, 'beneficiaire_id');
    }

    public function getNameAttribute(): string
    {
        return trim("{$this->prenom} {$this->nom}");
    }

    public function scopeActif($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeConducteur($query)
    {
        return $query->where('is_conducteur', true);
    }
}

