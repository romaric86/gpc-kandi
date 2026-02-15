<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Parametre extends Model
{
    use HasFactory;

    protected $fillable = ['cle', 'valeur', 'description'];

    /**
     * Récupérer la valeur d'un paramètre par sa clé
     */
    public static function val(string $cle, mixed $default = null): mixed
    {
        return static::where('cle', $cle)->value('valeur') ?? $default;
    }

    /**
     * Définir la valeur d'un paramètre
     */
    public static function set(string $cle, mixed $valeur, ?string $description = null): void
    {
        static::updateOrCreate(
            ['cle' => $cle],
            array_filter([
                'valeur' => (string) $valeur,
                'description' => $description,
            ])
        );
    }
}

