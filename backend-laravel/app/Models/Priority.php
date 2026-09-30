<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Priority extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',         // CHECK (priority IN ('baja', 'normal', 'alta', 'urgente'))
        'description',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
