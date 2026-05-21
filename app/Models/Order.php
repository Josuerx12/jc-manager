<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasUuids;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_SENT = 'sent';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'customer_id',
        'coupon_id',
        'status',
        'subtotal_amount',
        'discount_amount',
        'total_amount',
        'notes',
        'valid_until',
    ];

    protected $attributes = [
        'status' => self::STATUS_DRAFT,
        'subtotal_amount' => '0.00',
        'discount_amount' => '0.00',
        'total_amount' => '0.00',
    ];

    protected $casts = [
        'id' => 'string',
        'customer_id' => 'string',
        'coupon_id' => 'string',
        'subtotal_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'valid_until' => 'datetime',
    ];

    public static function statusOptions(): array
    {
        return [
            self::STATUS_DRAFT => 'Rascunho',
            self::STATUS_SENT => 'Enviado',
            self::STATUS_APPROVED => 'Aprovado',
            self::STATUS_REJECTED => 'Recusado',
        ];
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }

    public function orderProducts()
    {
        return $this->hasMany(OrderProduct::class);
    }

    public function orderServices()
    {
        return $this->hasMany(OrderService::class);
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'order_products')
            ->withPivot(['quantity', 'item_name', 'unit_price', 'total_amount'])
            ->withTimestamps();
    }

    public function services()
    {
        return $this->belongsToMany(Service::class, 'order_services')
            ->withPivot(['quantity', 'item_name', 'unit_price', 'total_amount'])
            ->withTimestamps();
    }
}
