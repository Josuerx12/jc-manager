<?php

namespace App\Filament\Dashboard\Widgets;

use App\Models\Order;
use Filament\Widgets\ChartWidget;

class OrdersStatusChart extends ChartWidget
{
    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = [
        'md' => 2,
        'xl' => 1,
    ];

    protected ?string $heading = 'Funil de orçamentos';

    protected ?string $description = 'Distribuição por status.';

    protected string $color = 'warning';

    protected function getData(): array
    {
        $statuses = Order::statusOptions();

        return [
            'datasets' => [
                [
                    'data' => collect(array_keys($statuses))
                        ->map(fn (string $status): int => Order::query()->where('status', $status)->count())
                        ->all(),
                    'backgroundColor' => ['#94a3b8', '#38bdf8', '#22c55e', '#ef4444'],
                    'borderWidth' => 0,
                ],
            ],
            'labels' => array_values($statuses),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
