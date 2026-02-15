<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FamilleArticle extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'libelle', 'description', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class, 'famille_id');
    }

    public function scopeActif($query)
    {
        return $query->where('is_active', true);
    }
}

