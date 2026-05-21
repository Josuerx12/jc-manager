<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasUuids;

    protected $fillable = [
        'code',
        'discount_amount',
        'expires_at',
    ];

    protected $casts = [
        'id' => 'string',
        'discount_amount' => 'decimal:2',
        'expires_at' => 'date',
    ];

    public function isValid(): bool
    {
        return $this->expires_at?->isFuture() ?? false;
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
