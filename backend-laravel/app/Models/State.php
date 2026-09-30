<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class State extends Model
{
    use HasFactory;

    protected $fillable = [
        'status',       // CHECK (status IN ('pendiente', 'en_proceso', 'completada', 'cancelada'))
        'description',
    ];

    protected function orders()
    {
        return $this->hasMany(Order::class);
    }
}
