<?php

namespace App\Filament\Resources\DiningVenues\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class DiningVenueForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Restoran / Lounge')
                    ->columns(3)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Restoran / Lounge')
                            ->live(debounce: 250)
                            ->afterStateUpdated(fn ($set, ?string $state) => $set('slug', Str::slug((string) $state)))
                            ->required(),
                        TextInput::make('slug')
                            ->label('Slug URL')
                            ->helperText('Otomatis mengikuti Nama/Judul')
                            ->required(),
                        TextInput::make('opening_hours')
                            ->label('Jam Operasional')
                            ->default('06:00 - 22:00 WIB')
                            ->required(),
                        TextInput::make('cuisine_type')
                            ->label('Jenis Kuliner')
                            ->default('Nusantara & Internasional')
                            ->required(),
                        TextInput::make('sort_order')
                            ->label('Urutan Tampil')
                            ->numeric()
                            ->default(0)
                            ->required(),
                    ]),

                Section::make('Deskripsi, Menu & Foto')
                    ->columnSpanFull()
                    ->schema([
                        RichEditor::make('description')
                            ->label('Deskripsi Lengkap')
                            ->columnSpanFull(),
                        TagsInput::make('signature_menus')
                            ->label('Menu Unggulan')
                            ->placeholder('Ketik nama menu lalu tekan Enter')
                            ->columnSpanFull(),
                        FileUpload::make('images')
                            ->label('Unggah Foto Restoran')
                            ->image()
                            ->multiple()
                            ->reorderable()
                            ->panelLayout('grid')
                            ->imagePreviewHeight('150')
                            ->disk('public')
                            ->directory('dining')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
