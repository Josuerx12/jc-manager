<?php

namespace App\Filament\Dashboard\Widgets;

use App\Models\Order;
use Filament\Widgets\ChartWidget;

class OrdersRevenueChart extends ChartWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = [
        'md' => 2,
        'xl' => 1,
    ];

    protected ?string $heading = 'Orçamentos nos últimos 30 dias';

    protected ?string $description = 'Volume criado e valores aprovados por dia.';

    protected string $color = 'primary';

    protected function getData(): array
    {
        $days = collect(range(29, 0))->map(fn (int $daysAgo) => now()->subDays($daysAgo));

        return [
            'datasets' => [
                [
                    'label' => 'Orçamentos criados',
                    'data' => $days->map(fn ($date): int => Order::query()
                        ->whereBetween('created_at', [$date->copy()->startOfDay(), $date->copy()->endOfDay()])
                        ->count())->all(),
                    'borderColor' => '#2563eb',
                    'backgroundColor' => 'rgba(37, 99, 235, 0.12)',
                    'tension' => 0.35,
                    'yAxisID' => 'y',
                ],
                [
                    'label' => 'Receita aprovada',
                    'data' => $days->map(fn ($date): float => (float) Order::query()
                        ->where('status', Order::STATUS_APPROVED)
                        ->whereBetween('created_at', [$date->copy()->startOfDay(), $date->copy()->endOfDay()])
                        ->sum('total_amount'))->all(),
                    'borderColor' => '#10b981',
                    'backgroundColor' => 'rgba(16, 185, 129, 0.12)',
                    'tension' => 0.35,
                    'yAxisID' => 'y1',
                ],
            ],
            'labels' => $days->map(fn ($date): string => $date->format('d/m'))->all(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
