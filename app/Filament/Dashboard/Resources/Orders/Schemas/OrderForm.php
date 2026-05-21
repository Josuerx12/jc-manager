<?php

namespace App\Filament\Dashboard\Resources\Orders\Schemas;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\Service;
use App\Services\OrderPricingService;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Cliente e status')
                    ->columns(2)
                    ->schema([
                        Select::make('customer_id')
                            ->label('Cliente')
                            ->relationship('customer', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('status')
                            ->label('Status')
                            ->options(Order::statusOptions())
                            ->default(Order::STATUS_DRAFT)
                            ->required(),
                        Select::make('coupon_id')
                            ->label('Cupom de desconto')
                            ->options(fn (): array => Coupon::query()
                                ->orderBy('code')
                                ->get()
                                ->mapWithKeys(fn (Coupon $coupon): array => [
                                    $coupon->id => "{$coupon->code} - " . number_format((float) $coupon->discount_amount, 2, ',', '.') . '%',
                                ])
                                ->all())
                            ->searchable()
                            ->live()
                            ->placeholder('Sem cupom'),
                        DateTimePicker::make('valid_until')
                            ->label('Validade do orçamento'),
                    ]),

                Section::make('Produtos')
                    ->schema([
                        Repeater::make('orderProducts')
                            ->label('Produtos do orçamento')
                            ->addActionLabel('Adicionar produto')
                            ->defaultItems(0)
                            ->columns(11)
                            ->schema([
                                Select::make('product_id')
                                    ->label('Produto')
                                    ->options(fn (): array => Product::query()
                                        ->orderBy('name')
                                        ->pluck('name', 'id')
                                        ->all())
                                    ->searchable()
                                    ->required()
                                    ->live()
                                    ->columnSpan(5)
                                    ->afterStateUpdated(function (Set $set, ?string $state): void {
                                        $product = $state ? Product::query()->find($state) : null;

                                        $set('item_name', $product?->name);
                                        $set('unit_price', $product ? (float) $product->price : 0);
                                        $set('quantity', 1);
                                    }),
                                TextInput::make('item_name')
                                    ->label('Descrição')
                                    ->required()
                                    ->maxLength(255)
                                    ->columnSpan(3),
                                TextInput::make('quantity')
                                    ->label('Qtd.')
                                    ->numeric()
                                    ->minValue(1)
                                    ->default(1)
                                    ->required()
                                    ->live(onBlur: true)
                                    ->columnSpan(1),
                                TextInput::make('unit_price')
                                    ->label('Valor un.')
                                    ->numeric()
                                    ->prefix('R$')
                                    ->minValue(0)
                                    ->step(0.01)
                                    ->required()
                                    ->live(onBlur: true)
                                    ->columnSpan(2),
                            ]),
                    ]),

                Section::make('Serviços')
                    ->schema([
                        Repeater::make('orderServices')
                            ->label('Serviços prestados')
                            ->addActionLabel('Adicionar serviço')
                            ->defaultItems(0)
                            ->columns(11)
                            ->schema([
                                Select::make('service_id')
                                    ->label('Serviço')
                                    ->options(fn (): array => Service::query()
                                        ->orderBy('name')
                                        ->pluck('name', 'id')
                                        ->all())
                                    ->searchable()
                                    ->required()
                                    ->live()
                                    ->columnSpan(5)
                                    ->afterStateUpdated(function (Set $set, ?string $state): void {
                                        $service = $state ? Service::query()->find($state) : null;

                                        $set('item_name', $service?->name);
                                        $set('unit_price', $service ? (float) $service->price : 0);
                                        $set('quantity', 1);
                                    }),
                                TextInput::make('item_name')
                                    ->label('Descrição')
                                    ->required()
                                    ->maxLength(255)
                                    ->columnSpan(3),
                                TextInput::make('quantity')
                                    ->label('Qtd.')
                                    ->numeric()
                                    ->minValue(1)
                                    ->default(1)
                                    ->required()
                                    ->live(onBlur: true)
                                    ->columnSpan(1),
                                TextInput::make('unit_price')
                                    ->label('Valor un.')
                                    ->numeric()
                                    ->prefix('R$')
                                    ->minValue(0)
                                    ->step(0.01)
                                    ->required()
                                    ->live(onBlur: true)
                                    ->columnSpan(2),
                            ]),
                    ]),

                Section::make('Resumo')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                Placeholder::make('subtotal_preview')
                                    ->label('Subtotal')
                                    ->content(fn (Get $get): string => OrderPricingService::formatMoney(self::previewTotals($get)['subtotal_amount'])),
                                Placeholder::make('discount_preview')
                                    ->label('Desconto')
                                    ->content(fn (Get $get): string => OrderPricingService::formatMoney(self::previewTotals($get)['discount_amount'])),
                                Placeholder::make('total_preview')
                                    ->label('Total')
                                    ->content(fn (Get $get): string => OrderPricingService::formatMoney(self::previewTotals($get)['total_amount'])),
                            ]),
                        Textarea::make('notes')
                            ->label('Observações para o orçamento')
                            ->maxLength(65535)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    private static function previewTotals(Get $get): array
    {
        return OrderPricingService::calculate([
            'coupon_id' => $get('coupon_id'),
            'orderProducts' => $get('orderProducts') ?? [],
            'orderServices' => $get('orderServices') ?? [],
        ]);
    }
}
