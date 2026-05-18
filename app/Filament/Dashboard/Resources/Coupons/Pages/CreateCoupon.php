<?php

namespace App\Filament\Dashboard\Resources\Coupons\Pages;

use App\Filament\Dashboard\Resources\Coupons\CouponResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCoupon extends CreateRecord
{
    protected static string $resource = CouponResource::class;
}
