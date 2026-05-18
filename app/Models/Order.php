<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'customer_id',
        'total_price',
        'status',
    ];

    protected $casts = [
        'id' => 'string',
        'customer_id' => 'string',
        'total_price' => 'decimal:2',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'order_products')
            ->withPivot('quantity')
            ->withTimestamps();
    }

    public function services()
    {
        return $this->belongsToMany(Service::class, 'order_services')
            ->withTimestamps();
    }
}
