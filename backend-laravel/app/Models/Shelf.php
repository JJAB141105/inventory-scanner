<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shelf extends Model
{
    use HasFactory;

    protected $fillable = [
        'aisle_id',
        'code', // 'AAA', 'AAB', ..., 'ZZZ'
        'position_order',
        'number_levels'
    ];

    protected function casts(): array
    {
        return [
            'position_order' => 'integer',
            'number_levels' => 'integer'
        ];
    }

    public function aisle()
    {
        return $this->belongsTo(Aisle::class);
    }

    public function positions()
    {
        return $this->hasMany(Position::class);
    }
}
