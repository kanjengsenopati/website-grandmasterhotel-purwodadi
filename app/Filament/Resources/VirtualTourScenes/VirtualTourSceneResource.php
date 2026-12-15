<?php

namespace App\Filament\Resources\VirtualTourScenes;

use App\Filament\Resources\VirtualTourScenes\Pages\CreateVirtualTourScene;
use App\Filament\Resources\VirtualTourScenes\Pages\EditVirtualTourScene;
use App\Filament\Resources\VirtualTourScenes\Pages\ListVirtualTourScenes;
use App\Filament\Resources\VirtualTourScenes\Schemas\VirtualTourSceneForm;
use App\Filament\Resources\VirtualTourScenes\Tables\VirtualTourScenesTable;
use App\Models\VirtualTourScene;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class VirtualTourSceneResource extends Resource
{
    protected static ?string $model = VirtualTourScene::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedGlobeAlt;
    protected static string|\UnitEnum|null $navigationGroup = 'Pemasaran & Media';
    protected static ?string $navigationLabel = 'Tour 360° & Street View';
    protected static ?string $modelLabel = 'Tour 360° & Street View';
    protected static ?string $pluralModelLabel = 'Tour 360° & Street View';
    protected static ?int $navigationSort = 2;
    public static function canAccess(): bool
    {
        return auth()->user()?->hasPermission('virtual_tours') ?? false;
    }



    public static function form(Schema $schema): Schema
    {
        return VirtualTourSceneForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VirtualTourScenesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListVirtualTourScenes::route('/'),
            'create' => CreateVirtualTourScene::route('/create'),
            'edit' => EditVirtualTourScene::route('/{record}/edit'),
        ];
    }
}
