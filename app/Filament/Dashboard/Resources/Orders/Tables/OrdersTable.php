<?php

namespace App\Filament\Dashboard\Resources\Orders\Tables;

use App\Models\Order;
use App\Services\OrderQuoteEmailService;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Throwable;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('customer.name')
                    ->label('Cliente')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => Order::statusOptions()[$state] ?? '-')
                    ->color(fn (?string $state): string => match ($state) {
                        Order::STATUS_DRAFT => 'gray',
                        Order::STATUS_SENT => 'info',
                        Order::STATUS_APPROVED => 'success',
                        Order::STATUS_REJECTED => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),
                TextColumn::make('subtotal_amount')
                    ->label('Subtotal')
                    ->money('BRL', true)
                    ->sortable(),
                TextColumn::make('discount_amount')
                    ->label('Desconto')
                    ->money('BRL', true)
                    ->sortable(),
                TextColumn::make('total_amount')
                    ->label('Total')
                    ->money('BRL', true)
                    ->sortable(),
                TextColumn::make('coupon.code')
                    ->label('Cupom')
                    ->placeholder('-')
                    ->toggleable(),
                TextColumn::make('created_at')
                    ->label('Criado em')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(Order::statusOptions()),
                SelectFilter::make('customer')
                    ->label('Cliente')
                    ->relationship('customer', 'name')
                    ->searchable()
                    ->preload(),
            ])
            ->recordActions([
                Action::make('send_quote_email')
                    ->label('Enviar e-mail')
                    ->icon(Heroicon::Envelope)
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Enviar orçamento por e-mail')
                    ->modalDescription(fn (Order $record): string => 'O PDF será enviado para ' . ($record->customer?->email ?? 'o e-mail do cliente') . ' e o orçamento será marcado como Enviado.')
                    ->modalSubmitActionLabel('Enviar orçamento')
                    ->disabled(fn (Order $record): bool => blank($record->customer?->email))
                    ->action(function (Order $record): void {
                        try {
                            app(OrderQuoteEmailService::class)->send($record);

                            Notification::make()
                                ->title('Orçamento enviado')
                                ->body('O e-mail foi enviado para o cliente e o status foi alterado para Enviado.')
                                ->success()
                                ->send();
                        } catch (Throwable $exception) {
                            report($exception);

                            Notification::make()
                                ->title('Falha ao enviar orçamento')
                                ->body($exception->getMessage())
                                ->danger()
                                ->send();
                        }
                    }),
                Action::make('download_pdf')
                    ->label('PDF')
                    ->icon(Heroicon::DocumentArrowDown)
                    ->url(fn (Order $record): string => route('orders.pdf', $record))
                    ->openUrlInNewTab(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
