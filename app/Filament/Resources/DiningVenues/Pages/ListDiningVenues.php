<?php

namespace App\Filament\Resources\DiningVenues\Pages;

use App\Filament\Resources\DiningVenues\DiningVenueResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDiningVenues extends ListRecords
{
    protected static string $resource = DiningVenueResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
