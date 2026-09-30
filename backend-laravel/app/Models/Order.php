<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number', // '2025-01-00001'
        'state_id',
        'priority_id',
        'assigned_user_id', 
        'client_id',
        'notes',
        'started_at',
        'completed_at',
    ];

    protected function casts(): array{
        return [
            'started_at' => 'datetime',
            'completed_at' => 'datetime'
        ];
    }
    
    public function state()
    {
        return $this->belongsTo(State::class);
    }

    public function priority()
    {
        return $this->belongsTo(Priority::class);
    }

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
