<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Position extends Model
{
    use HasFactory;

    protected $fillable = [
        'code', // '00', '01', ..., '99'
        'shelf_id',
        'level_number', //ej: 1, 2, ... Pero <= number_levels de la tabla shelf
        'height_cm',
        'width_cm',
        'bar_code', // ej: P01-AAA-1-00  // representa el pasillo, estante, nivel y posicion
        'is_picking_zone', // default false
        'max_capacity',
    ];

    protected function casts(): array{
        return [
            'level_number' => 'integer',
            'height_cm' => 'integer',
            'width_cm' => 'integer',
            'is_picking_zone' => 'boolean',
            'max_capacity' => 'integer'
        ];
    }

    public function shelf()
    {
        return $this->belongsTo(Shelf::class);
    }

    public function inventoryMovements()
    {
        return $this->hasMany(InventoryMovement::class);
    }

    public function productLocations()
    {
        return $this->hasMany(ProductLocation::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function audits()
    {
        return $this->hasMany(Audit::class);
    }
}
