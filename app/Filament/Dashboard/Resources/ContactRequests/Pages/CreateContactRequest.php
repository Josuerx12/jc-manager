<?php

namespace App\Filament\Dashboard\Resources\ContactRequests\Pages;

use App\Filament\Dashboard\Resources\ContactRequests\ContactRequestResource;
use Filament\Resources\Pages\CreateRecord;

class CreateContactRequest extends CreateRecord
{
    protected static string $resource = ContactRequestResource::class;
}
