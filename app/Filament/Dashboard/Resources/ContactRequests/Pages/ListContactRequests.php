<?php

namespace App\Filament\Dashboard\Resources\ContactRequests\Pages;

use App\Filament\Dashboard\Resources\ContactRequests\ContactRequestResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListContactRequests extends ListRecords
{
    protected static string $resource = ContactRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
