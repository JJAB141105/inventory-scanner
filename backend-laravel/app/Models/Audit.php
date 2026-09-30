<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Audit extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product_id',
        'image_url',
        'result',                   // CHECK (result IN ('correcto', 'fuera_lugar'))
        'found_location_id',        // Donde se encontro
        'expected_location_id',     // Donde debia estar 
        'confidence', // ej: 90,23
        'notes',
        'audited_at',
    ];

    protected function casts(): array
    {
        return [
            'confidence' => 'decimal:2',
            'audited_at' => 'datetime'
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function foundLocation()
    {
        return $this->belongsTo(Position::class, 'found_location_id');
    }

    public function expectedLocation()
    {
        return $this->belongsTo(Position::class, 'expected_location_id');
    }
}
