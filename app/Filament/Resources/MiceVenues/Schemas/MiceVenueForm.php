<?php

namespace App\Filament\Resources\MiceVenues\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\RawJs;
use Illuminate\Support\Str;

class MiceVenueForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Utama Venue / Paket')
                    ->columns(3)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Venue / Paket')
                            ->placeholder('Contoh: Grand Master Ballroom')
                            ->live(debounce: 250)
                            ->afterStateUpdated(fn ($set, ?string $state) => $set('slug', Str::slug((string) $state)))
                            ->required(),
                        TextInput::make('slug')
                            ->label('Slug URL')
                            ->helperText('Otomatis mengikuti Nama/Judul')
                            ->placeholder('grand-master-ballroom')
                            ->required(),
                        Select::make('type')
                            ->label('Tipe Venue')
                            ->options([
                                'ballroom' => 'Ballroom',
                                'meeting' => 'Ruang Meeting',
                                'wedding' => 'Paket Pernikahan (Wedding)',
                            ])
                            ->default('ballroom')
                            ->native(false)
                            ->required(),
                        TextInput::make('capacity_theater')
                            ->label('Kapasitas Theater')
                            ->suffix('Orang')
                            ->mask(RawJs::make("\$money(\$input, ',', '.', 0)"))
                            ->formatStateUsing(fn ($state) => number_format((int) ($state ?? 100), 0, ',', '.'))
                            ->dehydrateStateUsing(fn ($state) => (int) preg_replace('/\D/', '', (string) $state))
                            ->default(100)
                            ->required(),
                        TextInput::make('capacity_banquet')
                            ->label('Kapasitas Banquet')
                            ->suffix('Orang')
                            ->mask(RawJs::make("\$money(\$input, ',', '.', 0)"))
                            ->formatStateUsing(fn ($state) => number_format((int) ($state ?? 80), 0, ',', '.'))
                            ->dehydrateStateUsing(fn ($state) => (int) preg_replace('/\D/', '', (string) $state))
                            ->default(80)
                            ->required(),
                        TextInput::make('price_start')
                            ->label('Harga Mulai')
                            ->prefix('Rp')
                            ->mask(RawJs::make("\$money(\$input, ',', '.', 0)"))
                            ->formatStateUsing(fn ($state) => number_format((int) ($state ?? 0), 0, ',', '.'))
                            ->dehydrateStateUsing(fn ($state) => (int) preg_replace('/\D/', '', (string) $state))
                            ->default(0)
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
                    ]),

                Section::make('Deskripsi & Media Gambar')
                    ->columnSpanFull()
                    ->schema([
                        RichEditor::make('description')
                            ->label('Deskripsi Lengkap')
                            ->columnSpanFull(),
                        TagsInput::make('features')
                            ->label('Fitur & Fasilitas Unggulan')
                            ->placeholder('Ketik fitur lalu tekan Enter')
                            ->columnSpanFull(),
                        FileUpload::make('images')
                            ->label('Unggah Foto Venue (Bisa Lebih Dari 1)')
                            ->image()
                            ->multiple()
                            ->reorderable()
                            ->panelLayout('grid')
                            ->imagePreviewHeight('150')
                            ->disk('public')
                            ->directory('mice')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
