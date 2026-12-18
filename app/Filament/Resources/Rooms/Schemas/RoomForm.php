<?php

namespace App\Filament\Resources\Rooms\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\RawJs;
use Illuminate\Support\Str;

class RoomForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Kamar & Tarif')
                    ->columns(3)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Kamar / Suite')
                            ->live(debounce: 250)
                            ->afterStateUpdated(fn ($set, ?string $state) => $set('slug', Str::slug((string) $state)))
                            ->required(),
                        TextInput::make('slug')
                            ->label('Slug URL')
                            ->helperText('Otomatis mengikuti Nama/Judul')
                            ->required(),
                        Select::make('category')
                            ->label('Kategori Kamar')
                            ->options([
                                'Deluxe' => 'Deluxe',
                                'Suite' => 'Suite',
                                'Family' => 'Family',
                                'Presidential' => 'Presidential',
                            ])
                            ->default('Deluxe')
                            ->native(false)
                            ->required(),
                        TextInput::make('price_per_night')
                            ->label('Tarif per Malam')
                            ->prefix('Rp')
                            ->mask(RawJs::make("\$money(\$input, ',', '.', 0)"))
                            ->formatStateUsing(fn ($state) => number_format((int) ($state ?? 0), 0, ',', '.'))
                            ->dehydrateStateUsing(fn ($state) => (int) preg_replace('/\D/', '', (string) $state))
                            ->default(0)
                            ->required(),
                        TextInput::make('size_sqm')
                            ->label('Luas Kamar')
                            ->suffix('m²')
                            ->numeric()
                            ->default(32)
                            ->required(),
                        TextInput::make('max_guests')
                            ->label('Maksimal Tamu')
                            ->suffix('Orang')
                            ->numeric()
                            ->default(2)
                            ->required(),
                        TextInput::make('bed_type')
                            ->label('Tipe Tempat Tidur')
                            ->default('King Bed')
                            ->required(),
                        Select::make('virtual_tour_scene_id')
                            ->label('Tautkan Tour 360°')
                            ->relationship('virtualTourScene', 'title')
                            ->searchable()
                            ->preload(),
                        TextInput::make('sort_order')
                            ->label('Urutan Tampil')
                            ->numeric()
                            ->default(0)
                            ->required(),
                        Toggle::make('is_featured')
                            ->label('Tampilkan sebagai Kamar Unggulan')
                            ->default(true)
                            ->required(),
                    ]),

                Section::make('Deskripsi & Galeri Foto')
                    ->columnSpanFull()
                    ->schema([
                        Textarea::make('short_description')
                            ->label('Deskripsi Singkat')
                            ->rows(2)
                            ->columnSpanFull(),
                        RichEditor::make('description')
                            ->label('Deskripsi Lengkap Kamar')
                            ->columnSpanFull(),
                        TagsInput::make('amenities')
                            ->label('Fasilitas di Dalam Kamar')
                            ->placeholder('Ketik fasilitas lalu tekan Enter')
                            ->columnSpanFull(),
                        FileUpload::make('images')
                            ->label('Unggah Foto Kamar (Bisa Lebih Dari 1)')
                            ->image()
                            ->multiple()
                            ->reorderable()
                            ->panelLayout('grid')
                            ->imagePreviewHeight('150')
                            ->disk('public')
                            ->directory('rooms')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
