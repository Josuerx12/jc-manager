<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasUuids;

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
            ->withPivot(['quantity', 'item_name', 'unit_price', 'total_amount'])
            ->withTimestamps();
    }
}
