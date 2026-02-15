<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Bien extends Model
{
    use SoftDeletes;
    protected $guarded = [];
    protected $casts = ['caracteristiques_techniques' => 'array', 'date_acquisition' => 'date'];

    protected static function booted()
    {
        static::creating(function ($bien) {
            if (empty($bien->code_inventaire)) {
                $last = static::latest('id')->first();
                $number = $last ? ($last->id + 1) : 1;
                $bien->code_inventaire = 'KANDI-' . str_pad($number, 3, '0', STR_PAD_LEFT);
            }
        });
    }
    public function category() { return $this->belongsTo(Category::class); }
    public function service() { return $this->belongsTo(Service::class); }
}