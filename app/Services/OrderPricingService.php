<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\Product;
use App\Models\Service;

class OrderPricingService
{
    public static function calculate(array $data): array
    {
        $productItems = self::normalizeProducts($data['orderProducts'] ?? []);
        $serviceItems = self::normalizeServices($data['orderServices'] ?? []);
        $subtotal = self::sumItems($productItems) + self::sumItems($serviceItems);
        $discount = self::couponDiscount($data['coupon_id'] ?? null, $subtotal);

        return [
            'product_items' => $productItems,
            'service_items' => $serviceItems,
            'subtotal_amount' => round($subtotal, 2),
            'discount_amount' => round($discount, 2),
            'total_amount' => round(max($subtotal - $discount, 0), 2),
        ];
    }

    public static function formatMoney(float|int|string|null $amount): string
    {
        return 'R$ ' . number_format((float) $amount, 2, ',', '.');
    }

    private static function normalizeProducts(array $items): array
    {
        $products = Product::query()
            ->whereIn('id', collect($items)->pluck('product_id')->filter()->all())
            ->get()
            ->keyBy('id');

        return collect($items)
            ->filter(fn (array $item): bool => filled($item['product_id'] ?? null))
            ->map(function (array $item) use ($products): array {
                $product = $products->get($item['product_id']);
                $quantity = max((int) ($item['quantity'] ?? 1), 1);
                $unitPrice = (float) ($item['unit_price'] ?? $product?->price ?? 0);

                return [
                    'product_id' => $item['product_id'],
                    'item_name' => $item['item_name'] ?? $product?->name,
                    'quantity' => $quantity,
                    'unit_price' => self::decimal($unitPrice),
                    'total_amount' => self::decimal($unitPrice * $quantity),
                ];
            })
            ->values()
            ->all();
    }

    private static function normalizeServices(array $items): array
    {
        $services = Service::query()
            ->whereIn('id', collect($items)->pluck('service_id')->filter()->all())
            ->get()
            ->keyBy('id');

        return collect($items)
            ->filter(fn (array $item): bool => filled($item['service_id'] ?? null))
            ->map(function (array $item) use ($services): array {
                $service = $services->get($item['service_id']);
                $quantity = max((int) ($item['quantity'] ?? 1), 1);
                $unitPrice = (float) ($item['unit_price'] ?? $service?->price ?? 0);

                return [
                    'service_id' => $item['service_id'],
                    'item_name' => $item['item_name'] ?? $service?->name,
                    'quantity' => $quantity,
                    'unit_price' => self::decimal($unitPrice),
                    'total_amount' => self::decimal($unitPrice * $quantity),
                ];
            })
            ->values()
            ->all();
    }

    private static function sumItems(array $items): float
    {
        return (float) collect($items)->sum('total_amount');
    }

    private static function couponDiscount(?string $couponId, float $subtotal): float
    {
        if (! $couponId || $subtotal <= 0) {
            return 0;
        }

        $coupon = Coupon::query()->find($couponId);

        if (! $coupon || ! $coupon->isValid()) {
            return 0;
        }

        $percentage = max((float) $coupon->discount_amount, 0);

        return min($subtotal * ($percentage / 100), $subtotal);
    }

    private static function decimal(float $amount): string
    {
        return number_format($amount, 2, '.', '');
    }
}
