<?php

namespace App\Filament\Dashboard\Resources\Coupons\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CouponForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                TextInput::make('code')
                    ->label('Codigo do cupom')
                    ->required()
                    ->unique(table: 'coupons', column: 'code', ignoreRecord: true)
                    ->maxLength(255),
                TextInput::make('discount_amount')
                    ->label('Desconto (%)')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(100)
                    ->step(0.01),
                DateTimePicker::make('expires_at')
                    ->label('Data de expiração')
                    ->required()
            ]);
    }
}
