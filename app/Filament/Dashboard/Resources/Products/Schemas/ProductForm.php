<?php

namespace App\Filament\Dashboard\Resources\Products\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                TextInput::make('name')
                    ->label('Nome do produto')
                    ->required()
                    ->maxLength(255),
                TextInput::make('price')
                    ->label('Preço')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->step(0.01),
                TextInput::make('stock')
                    ->label('Estoque')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->step(1),
                Textarea::make('description')
                    ->label('Descrição')
                    ->maxLength(65535),
            ]);
    }
}
