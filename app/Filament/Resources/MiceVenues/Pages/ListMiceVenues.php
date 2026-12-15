<?php

namespace App\Filament\Resources\MiceVenues\Pages;

use App\Filament\Resources\MiceVenues\MiceVenueResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMiceVenues extends ListRecords
{
    protected static string $resource = MiceVenueResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
