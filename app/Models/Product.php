<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasUuids;

    protected $fillable = [
        'name',
        'description',
        'price',
        'stock',
    ];

    protected $casts = [
        'id' => 'string',
        'price' => 'decimal:2',
        'stock' => 'integer',
    ];

    public function orders()
    {
        return $this->belongsToMany(Order::class, 'order_products')
            ->withPivot(['quantity', 'item_name', 'unit_price', 'total_amount'])
            ->withTimestamps();
    }
}
