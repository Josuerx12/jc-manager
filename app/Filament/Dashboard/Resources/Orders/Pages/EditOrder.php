<?php

namespace App\Filament\Dashboard\Resources\Orders\Pages;

use App\Filament\Dashboard\Resources\Orders\OrderResource;
use App\Models\Order;
use App\Services\OrderQuoteEmailService;
use App\Services\OrderWriter;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Model;
use Throwable;

class EditOrder extends EditRecord
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('send_quote_email')
                ->label('Enviar por e-mail')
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
                ->label('Baixar PDF')
                ->icon(Heroicon::DocumentArrowDown)
                ->url(fn (Order $record): string => route('orders.pdf', $record))
                ->openUrlInNewTab(),
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        /** @var Order $record */
        $record = $this->getRecord()->load(['orderProducts', 'orderServices']);

        $data['orderProducts'] = $record->orderProducts
            ->map(fn ($item): array => [
                'product_id' => $item->product_id,
                'item_name' => $item->item_name,
                'quantity' => $item->quantity,
                'unit_price' => $item->unit_price,
            ])
            ->all();

        $data['orderServices'] = $record->orderServices
            ->map(fn ($item): array => [
                'service_id' => $item->service_id,
                'item_name' => $item->item_name,
                'quantity' => $item->quantity,
                'unit_price' => $item->unit_price,
            ])
            ->all();

        return $data;
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        /** @var Order $record */
        return OrderWriter::update($record, $data);
    }
}
