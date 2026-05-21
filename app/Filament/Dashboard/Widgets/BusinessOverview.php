<?php

namespace App\Filament\Dashboard\Widgets;

use App\Models\ContactRequest;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\Service;
use App\Services\OrderPricingService;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class BusinessOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected ?string $heading = 'Visão geral';

    protected ?string $description = 'Indicadores principais do comercial e do catálogo.';

    protected function getStats(): array
    {
        $monthStart = now()->startOfMonth();
        $approvedTotal = (float) Order::query()
            ->where('status', Order::STATUS_APPROVED)
            ->sum('total_amount');
        $monthApprovedTotal = (float) Order::query()
            ->where('status', Order::STATUS_APPROVED)
            ->where('created_at', '>=', $monthStart)
            ->sum('total_amount');
        $openQuotes = Order::query()
            ->whereIn('status', [Order::STATUS_DRAFT, Order::STATUS_SENT])
            ->count();
        $newContacts = ContactRequest::query()
            ->where('status', ContactRequest::STATUS_NEW)
            ->count();

        return [
            Stat::make('Receita aprovada', OrderPricingService::formatMoney($approvedTotal))
                ->description(OrderPricingService::formatMoney($monthApprovedTotal) . ' aprovados neste mês')
                ->descriptionIcon(Heroicon::ArrowTrendingUp)
                ->icon(Heroicon::Banknotes)
                ->color('success')
                ->chart($this->monthlyApprovedRevenueChart()),
            Stat::make('Orçamentos em aberto', $openQuotes)
                ->description('Rascunhos e enviados aguardando fechamento')
                ->descriptionIcon(Heroicon::Clock)
                ->icon(Heroicon::DocumentText)
                ->color('warning'),
            Stat::make('Contatos novos', $newContacts)
                ->description('Leads aguardando primeiro atendimento')
                ->descriptionIcon(Heroicon::ChatBubbleBottomCenterText)
                ->icon(Heroicon::Inbox)
                ->color('info'),
            Stat::make('Clientes', Customer::query()->count())
                ->description('Base cadastrada no sistema')
                ->icon(Heroicon::Users)
                ->color('primary'),
            Stat::make('Produtos', Product::query()->count())
                ->description('Itens disponíveis para orçamento')
                ->icon(Heroicon::ArchiveBox)
                ->color('gray'),
            Stat::make('Serviços', Service::query()->count())
                ->description('Serviços cadastrados no catálogo')
                ->icon(Heroicon::WrenchScrewdriver)
                ->color('gray'),
        ];
    }

    private function monthlyApprovedRevenueChart(): array
    {
        return collect(range(5, 0))
            ->map(function (int $monthsAgo): float {
                $date = now()->subMonths($monthsAgo);

                return (float) Order::query()
                    ->where('status', Order::STATUS_APPROVED)
                    ->whereBetween('created_at', [
                        $date->copy()->startOfMonth(),
                        $date->copy()->endOfMonth(),
                    ])
                    ->sum('total_amount');
            })
            ->all();
    }
}
