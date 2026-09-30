<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UnitOfMeasurement extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',  // CHECK (unit_measure IN ('pieza', 'metro', 'kilogramo', 'caja'))
        'description',
    ];

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}