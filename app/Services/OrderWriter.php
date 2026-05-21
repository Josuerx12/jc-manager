<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderWriter
{
    public static function create(array $data): Order
    {
        return DB::transaction(function () use ($data): Order {
            $items = OrderPricingService::calculate($data);
            self::ensureHasItems($items);
            $order = Order::query()->create(self::orderData($data, $items));

            self::syncItems($order, $items);

            return $order;
        });
    }

    public static function update(Order $order, array $data): Order
    {
        return DB::transaction(function () use ($order, $data): Order {
            $items = OrderPricingService::calculate($data);
            self::ensureHasItems($items);

            $order->update(self::orderData($data, $items));
            self::syncItems($order, $items);

            return $order->refresh();
        });
    }

    private static function orderData(array $data, array $items): array
    {
        return [
            'customer_id' => $data['customer_id'],
            'coupon_id' => $data['coupon_id'] ?? null,
            'status' => $data['status'] ?? Order::STATUS_DRAFT,
            'subtotal_amount' => self::decimal($items['subtotal_amount']),
            'discount_amount' => self::decimal($items['discount_amount']),
            'total_amount' => self::decimal($items['total_amount']),
            'notes' => $data['notes'] ?? null,
            'valid_until' => $data['valid_until'] ?? null,
        ];
    }

    private static function syncItems(Order $order, array $items): void
    {
        $order->orderProducts()->delete();
        $order->orderServices()->delete();

        $order->orderProducts()->createMany($items['product_items']);
        $order->orderServices()->createMany($items['service_items']);
    }

    private static function ensureHasItems(array $items): void
    {
        if (filled($items['product_items']) || filled($items['service_items'])) {
            return;
        }

        throw ValidationException::withMessages([
            'orderProducts' => 'Informe pelo menos um produto ou serviço para criar o orçamento.',
        ]);
    }

    private static function decimal(float|int|string $amount): string
    {
        return number_format((float) $amount, 2, '.', '');
    }
}
