<?php

namespace App\Filament\Resources\VirtualTourScenes\Pages;

use App\Filament\Resources\VirtualTourScenes\VirtualTourSceneResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditVirtualTourScene extends EditRecord
{
    protected static string $resource = VirtualTourSceneResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
