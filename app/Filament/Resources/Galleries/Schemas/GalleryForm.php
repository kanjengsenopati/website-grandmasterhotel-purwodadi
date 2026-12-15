<?php

namespace App\Filament\Resources\Galleries\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class GalleryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Foto Galeri')
                    ->columns(3)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('title')
                            ->label('Judul Foto')
                            ->required(),
                        Select::make('category')
                            ->label('Kategori Galeri')
                            ->options([
                                'Hotel' => 'Hotel & Fasad',
                                'Kamar' => 'Kamar & Suite',
                                'Ballroom' => 'Ballroom & MICE',
                                'Dining' => 'Dining & Lounge',
                                'Fasilitas' => 'Fasilitas & Waterpark',
                            ])
                            ->default('Hotel')
                            ->native(false)
                            ->required(),
                        TextInput::make('sort_order')
                            ->label('Urutan Tampil')
                            ->numeric()
                            ->default(0)
                            ->required(),
                        FileUpload::make('image')
                            ->label('Unggah Foto Galeri')
                            ->image()
                            ->disk('public')
                            ->directory('galleries')
                            ->required()
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
