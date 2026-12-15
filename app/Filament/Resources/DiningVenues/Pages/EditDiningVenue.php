<?php

namespace App\Filament\Resources\DiningVenues\Pages;

use App\Filament\Resources\DiningVenues\DiningVenueResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditDiningVenue extends EditRecord
{
    protected static string $resource = DiningVenueResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
