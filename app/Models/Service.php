<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'name',
        'price',
    ];

    protected $casts = [
        'id' => 'string',
        'price' => 'decimal:2',
    ];

    public function orders()
    {
        return $this->belongsToMany(Order::class, 'order_services')
            ->withTimestamps();
    }
}
