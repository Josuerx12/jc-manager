<?php

namespace App\Filament\Dashboard\Resources\ContactRequests\Schemas;

use App\Models\ContactRequest;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ContactRequestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Dados do contato')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Nome')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('email')
                            ->label('E-mail')
                            ->email()
                            ->required()
                            ->maxLength(255),
                        TextInput::make('phone')
                            ->label('WhatsApp / telefone')
                            ->tel()
                            ->required()
                            ->maxLength(30),
                        TextInput::make('company')
                            ->label('Empresa ou projeto')
                            ->maxLength(255),
                    ]),
                Section::make('Qualificação')
                    ->columns(2)
                    ->schema([
                        Select::make('service_type')
                            ->label('Tipo de solução')
                            ->options(ContactRequest::serviceTypeOptions())
                            ->required(),
                        Select::make('budget_range')
                            ->label('Orçamento estimado')
                            ->options(ContactRequest::budgetRangeOptions()),
                        Select::make('project_deadline')
                            ->label('Prazo desejado')
                            ->options(ContactRequest::deadlineOptions()),
                        Select::make('preferred_contact')
                            ->label('Preferência de contato')
                            ->options(ContactRequest::preferredContactOptions())
                            ->required(),
                        Textarea::make('message')
                            ->label('Mensagem')
                            ->columnSpanFull()
                            ->required()
                            ->maxLength(5000),
                    ]),
                Section::make('Gestão')
                    ->columns(2)
                    ->schema([
                        Select::make('status')
                            ->label('Status')
                            ->options(ContactRequest::statusOptions())
                            ->required(),
                        DateTimePicker::make('contacted_at')
                            ->label('Contatado em'),
                        TextInput::make('source_page')
                            ->label('Página de origem')
                            ->maxLength(255)
                            ->columnSpanFull(),
                        Toggle::make('accepted_privacy_terms')
                            ->label('Consentimento aceito'),
                    ]),
            ]);
    }
}
