<?php

namespace App\Filament\Dashboard\Resources\Coupons;

use App\Filament\Dashboard\Resources\Coupons\Pages\CreateCoupon;
use App\Filament\Dashboard\Resources\Coupons\Pages\EditCoupon;
use App\Filament\Dashboard\Resources\Coupons\Pages\ListCoupons;
use App\Filament\Dashboard\Resources\Coupons\Schemas\CouponForm;
use App\Filament\Dashboard\Resources\Coupons\Tables\CouponsTable;
use App\Models\Coupon;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class CouponResource extends Resource
{
    protected static ?string $model = Coupon::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Ticket;

    protected static ?string $recordTitleAttribute = 'Cupom de Desconto';
    protected static ?string $modelLabel = 'Cupom de Desconto';
    protected static ?string $pluralModelLabel = 'Cupons de Desconto';
    protected static string|UnitEnum|null $navigationGroup = 'Gerenciamento';

    public static function form(Schema $schema): Schema
    {
        return CouponForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CouponsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCoupons::route('/'),
            'create' => CreateCoupon::route('/create'),
            'edit' => EditCoupon::route('/{record}/edit'),
        ];
    }
}
