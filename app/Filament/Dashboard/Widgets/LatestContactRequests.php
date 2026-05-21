<?php

namespace App\Filament\Dashboard\Widgets;

use App\Filament\Dashboard\Resources\ContactRequests\ContactRequestResource;
use App\Models\ContactRequest;
use Filament\Actions\Action;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class LatestContactRequests extends TableWidget
{
    protected static ?int $sort = 5;

    protected int|string|array $columnSpan = [
        'md' => 2,
        'xl' => 1,
    ];

    public function table(Table $table): Table
    {
        return $table
            ->heading('Contatos recentes')
            ->description('Leads que chegaram pela página de contato.')
            ->query(fn (): Builder => ContactRequest::query()->latest())
            ->paginated(false)
            ->columns([
                TextColumn::make('name')
                    ->label('Nome')
                    ->searchable()
                    ->weight('bold'),
                TextColumn::make('service_type')
                    ->label('Interesse')
                    ->formatStateUsing(fn (?string $state): string => ContactRequest::serviceTypeOptions()[$state] ?? '-')
                    ->badge()
                    ->color('info'),
                TextColumn::make('status')
                    ->label('Status')
                    ->formatStateUsing(fn (?string $state): string => ContactRequest::statusOptions()[$state] ?? '-')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        ContactRequest::STATUS_NEW => 'info',
                        ContactRequest::STATUS_CONTACTED => 'warning',
                        ContactRequest::STATUS_QUALIFIED => 'primary',
                        ContactRequest::STATUS_CLOSED => 'success',
                        ContactRequest::STATUS_LOST => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('created_at')
                    ->label('Recebido')
                    ->since(),
            ])
            ->recordActions([
                Action::make('open')
                    ->label('Abrir')
                    ->icon(Heroicon::ArrowTopRightOnSquare)
                    ->url(fn (ContactRequest $record): string => ContactRequestResource::getUrl('edit', ['record' => $record])),
            ]);
    }
}
