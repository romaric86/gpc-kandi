<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $guarded = [];
    public function biens() { return $this->hasMany(Bien::class); }
}
