<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'last_name',
        'identity_card',
        'phone',
        'email',
        'address',
        'worker_at',
    ];

    protected function casts(): array
    {
        return [
            'identity_card' => 'integer',
            'phone' => 'integer',
            'worker_at' => 'datetime'
        ];
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
