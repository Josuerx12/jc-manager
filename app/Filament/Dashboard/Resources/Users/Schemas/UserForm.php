<?php

namespace App\Filament\Dashboard\Resources\Users\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->label('Nome')->required(),
                TextInput::make('email')->label('Email')->email()->required(),
                TextInput::make('password')->label('Senha')->password()->required(),
                TextInput::make('password_confirmation')->label('Confirmar Senha')->password()->required(),
            ]);
    }
}
