<?php

namespace App\Filament\Dashboard\Resources\ContactRequests;

use App\Filament\Dashboard\Resources\ContactRequests\Pages\CreateContactRequest;
use App\Filament\Dashboard\Resources\ContactRequests\Pages\EditContactRequest;
use App\Filament\Dashboard\Resources\ContactRequests\Pages\ListContactRequests;
use App\Filament\Dashboard\Resources\ContactRequests\Schemas\ContactRequestForm;
use App\Filament\Dashboard\Resources\ContactRequests\Tables\ContactRequestsTable;
use App\Models\ContactRequest;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class ContactRequestResource extends Resource
{
    protected static ?string $model = ContactRequest::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::ChatBubbleBottomCenterText;

    protected static ?string $recordTitleAttribute = 'name';
    protected static ?string $modelLabel = 'Contato';
    protected static ?string $pluralModelLabel = 'Contatos';
    protected static string|UnitEnum|null $navigationGroup = 'Vendas';

    public static function form(Schema $schema): Schema
    {
        return ContactRequestForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ContactRequestsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListContactRequests::route('/'),
            'create' => CreateContactRequest::route('/create'),
            'edit' => EditContactRequest::route('/{record}/edit'),
        ];
    }
}
