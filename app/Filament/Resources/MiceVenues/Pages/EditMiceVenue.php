<?php

namespace App\Filament\Resources\MiceVenues\Pages;

use App\Filament\Resources\MiceVenues\MiceVenueResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMiceVenue extends EditRecord
{
    protected static string $resource = MiceVenueResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
