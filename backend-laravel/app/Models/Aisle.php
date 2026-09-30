<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aisle extends Model
{
    use HasFactory;

    protected $fillable = [
        'code', // 'P01', 'P02', etc
        'name', // 'Tubos y Conexiones', etc
        'description',
    ];

    public function shelves()
    {
        return $this->hasMany(Shelf::class);
    }   
}
