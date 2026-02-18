<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RapportSequence extends Model
{
    protected $fillable = [
        'type',
        'annee',
        'last_number',
    ];
}
