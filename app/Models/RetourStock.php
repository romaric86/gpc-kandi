<?php

namespace App\Models;

use App\Enums\MotifRetourEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RetourStock extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference_bon', 'sortie_stock_id', 'date_retour',
        'service_id', 'motif', 'observation', 'user_id',
    ];

    protected $casts = [
        'date_retour' => 'date',
        'motif' => MotifRetourEnum::class,
    ];

    public function sortieStock(): BelongsTo
    {
        return $this->belongsTo(SortieStock::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function lignes(): HasMany
    {
        return $this->hasMany(RetourStockLigne::class);
    }

    public static function genererReference(): string
    {
        $prefix = 'BRT-' . now()->format('Y') . '-';
        $dernier = static::where('reference_bon', 'like', $prefix . '%')
            ->orderByDesc('reference_bon')->value('reference_bon');
        $num = $dernier ? ((int) substr($dernier, strlen($prefix)) + 1) : 1;
        return $prefix . str_pad($num, 4, '0', STR_PAD_LEFT);
    }
}

