<?php

namespace App\Filament\Dashboard\Widgets;

use App\Models\ContactRequest;
use Filament\Widgets\ChartWidget;

class ContactsTrendChart extends ChartWidget
{
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = [
        'md' => 2,
        'xl' => 1,
    ];

    protected ?string $heading = 'Leads recebidos';

    protected ?string $description = 'Solicitações de contato dos últimos 30 dias.';

    protected string $color = 'info';

    protected function getData(): array
    {
        $days = collect(range(29, 0))->map(fn (int $daysAgo) => now()->subDays($daysAgo));

        return [
            'datasets' => [
                [
                    'label' => 'Contatos',
                    'data' => $days->map(fn ($date): int => ContactRequest::query()
                        ->whereBetween('created_at', [$date->copy()->startOfDay(), $date->copy()->endOfDay()])
                        ->count())->all(),
                    'backgroundColor' => '#06b6d4',
                    'borderRadius' => 6,
                ],
            ],
            'labels' => $days->map(fn ($date): string => $date->format('d/m'))->all(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
