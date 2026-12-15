<?php

namespace App\Filament\Resources\DiningVenues;

use App\Filament\Resources\DiningVenues\Pages\CreateDiningVenue;
use App\Filament\Resources\DiningVenues\Pages\EditDiningVenue;
use App\Filament\Resources\DiningVenues\Pages\ListDiningVenues;
use App\Filament\Resources\DiningVenues\Schemas\DiningVenueForm;
use App\Filament\Resources\DiningVenues\Tables\DiningVenuesTable;
use App\Models\DiningVenue;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class DiningVenueResource extends Resource
{
    protected static ?string $model = DiningVenue::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFire;
    protected static string|\UnitEnum|null $navigationGroup = 'Akomodasi & Fasilitas';
    protected static ?string $navigationLabel = 'Dining & Restoran';
    protected static ?string $modelLabel = 'Dining & Restoran';
    protected static ?string $pluralModelLabel = 'Dining & Restoran';
    protected static ?int $navigationSort = 3;
    public static function canAccess(): bool
    {
        return auth()->user()?->hasPermission('dining') ?? false;
    }



    public static function form(Schema $schema): Schema
    {
        return DiningVenueForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DiningVenuesTable::configure($table);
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
            'index' => ListDiningVenues::route('/'),
            'create' => CreateDiningVenue::route('/create'),
            'edit' => EditDiningVenue::route('/{record}/edit'),
        ];
    }
}
