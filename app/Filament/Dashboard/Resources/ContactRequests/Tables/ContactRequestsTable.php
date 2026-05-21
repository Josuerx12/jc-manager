<?php

namespace App\Filament\Dashboard\Resources\ContactRequests\Tables;

use App\Models\ContactRequest;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ContactRequestsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('name')
                    ->label('Nome')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('email')
                    ->label('E-mail')
                    ->searchable(),
                TextColumn::make('phone')
                    ->label('Telefone')
                    ->searchable(),
                TextColumn::make('service_type')
                    ->label('Solução')
                    ->formatStateUsing(fn (?string $state): string => ContactRequest::serviceTypeOptions()[$state] ?? '-')
                    ->sortable(),
                TextColumn::make('budget_range')
                    ->label('Orçamento')
                    ->formatStateUsing(fn (?string $state): string => ContactRequest::budgetRangeOptions()[$state] ?? '-')
                    ->toggleable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => ContactRequest::statusOptions()[$state] ?? '-')
                    ->color(fn (?string $state): string => match ($state) {
                        ContactRequest::STATUS_NEW => 'info',
                        ContactRequest::STATUS_CONTACTED => 'warning',
                        ContactRequest::STATUS_QUALIFIED => 'primary',
                        ContactRequest::STATUS_CLOSED => 'success',
                        ContactRequest::STATUS_LOST => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Recebido em')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(ContactRequest::statusOptions()),
                SelectFilter::make('service_type')
                    ->label('Tipo de solução')
                    ->options(ContactRequest::serviceTypeOptions()),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
