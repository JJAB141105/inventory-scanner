<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScanHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product_id',
        'image_url',
        'confidence',
        'response_time_s',
        'scanned_at',
    ];

    protected function casts(): array
    {
        return [
            'confidence' => 'decimal:2',
            'response_time_s' => 'decimal:2',
            'scanned_at' => 'datetime',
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
}