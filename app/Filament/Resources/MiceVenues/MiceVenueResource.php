<?php

namespace App\Filament\Resources\MiceVenues;

use App\Filament\Resources\MiceVenues\Pages\CreateMiceVenue;
use App\Filament\Resources\MiceVenues\Pages\EditMiceVenue;
use App\Filament\Resources\MiceVenues\Pages\ListMiceVenues;
use App\Filament\Resources\MiceVenues\Schemas\MiceVenueForm;
use App\Filament\Resources\MiceVenues\Tables\MiceVenuesTable;
use App\Models\MiceVenue;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MiceVenueResource extends Resource
{
    protected static ?string $model = MiceVenue::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice2;
    protected static string|\UnitEnum|null $navigationGroup = 'Akomodasi & Fasilitas';
    protected static ?string $navigationLabel = 'Ballroom & MICE';
    protected static ?string $modelLabel = 'Ballroom & MICE';
    protected static ?string $pluralModelLabel = 'Ballroom & MICE';
    protected static ?int $navigationSort = 2;
    public static function canAccess(): bool
    {
        return auth()->user()?->hasPermission('mice') ?? false;
    }



    public static function form(Schema $schema): Schema
    {
        return MiceVenueForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MiceVenuesTable::configure($table);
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
            'index' => ListMiceVenues::route('/'),
            'create' => CreateMiceVenue::route('/create'),
            'edit' => EditMiceVenue::route('/{record}/edit'),
        ];
    }
}
