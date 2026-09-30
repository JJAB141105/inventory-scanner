<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movement extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',         // CHECK (movement_type IN ('entrada', 'salida', 'ajuste', 'transferencia'))
        'description',
    ];

    public function inventoryMovements()
    {
        return $this->hasMany(InventoryMovement::class);
    }
}
