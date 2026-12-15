<?php

namespace App\Filament\Resources\VirtualTourScenes\Pages;

use App\Filament\Resources\VirtualTourScenes\VirtualTourSceneResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListVirtualTourScenes extends ListRecords
{
    protected static string $resource = VirtualTourSceneResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
