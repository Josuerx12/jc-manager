<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class OrderService extends Model
{
    use HasUuids;

    protected $fillable = [
        'order_id',
        'service_id',
        'item_name',
        'quantity',
        'unit_price',
        'total_amount',
    ];

    protected $casts = [
        'id' => 'string',
        'order_id' => 'string',
        'service_id' => 'string',
        'quantity' => 'integer',
        'unit_price' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
