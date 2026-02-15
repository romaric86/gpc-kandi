<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MouvementBien extends Model
{
    use HasFactory;

    protected $table = 'mouvements';

    protected $fillable = [
        'bien_id', 'service_source_id', 'service_dest_id',
        'date_mouvement', 'motif', 'user_id', 'exercice_id',
    ];

    protected $casts = [
        'date_mouvement' => 'date',
    ];

    public function bien(): BelongsTo
    {
        return $this->belongsTo(Bien::class);
    }

    public function serviceSource(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'service_source_id');
    }

    public function serviceDest(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'service_dest_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function exercice(): BelongsTo
    {
        return $this->belongsTo(Exercice::class);
    }
}

