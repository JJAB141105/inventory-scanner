<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'sku',                  // Codigo interno
        'name',
        'description',
        'subcategory_id',
        'unit_of_measurement_id',
        'sale_price',
        'min_stock',
        'codigo_ia',
        'is_active',            // default true
        'image_url',
    ];

    protected function casts(): array
    {
        return [
            'sale_price' => 'decimal:2',
            'min_stock' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function subcategory()
    {
        return $this->belongsTo(Subcategory::class);
    }

    public function unitOfMeasurement()
    {
        return $this->belongsTo(UnitOfMeasurement::class);
    }

    public function productLocations()
    {
        return $this->hasMany(ProductLocation::class);
    }

    public function scanHistories()
    {
        return $this->hasMany(ScanHistory::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function inventoryMovements()
    {
        return $this->hasMany(InventoryMovement::class);
    }

    public function audits()
    {
        return $this->hasMany(Audit::class);
    }
}