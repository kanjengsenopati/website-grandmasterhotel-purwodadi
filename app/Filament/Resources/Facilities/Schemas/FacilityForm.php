<?php

namespace App\Filament\Resources\Facilities\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class FacilityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Fasilitas Hotel')
                    ->columns(3)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Fasilitas')
                            ->live(debounce: 250)
                            ->afterStateUpdated(fn ($set, ?string $state) => $set('slug', Str::slug((string) $state)))
                            ->required(),
                        TextInput::make('slug')
                            ->label('Slug URL')
                            ->helperText('Otomatis mengikuti Nama/Judul')
                            ->required(),
                        Select::make('category')
                            ->label('Kategori Fasilitas')
                            ->options([
                                'pool' => 'Kolam Renang',
                                'waterpark' => 'Waterpark Keluarga',
                                'spa' => 'Spa & Wellness',
                                'gym' => 'Pusat Kebugaran (Gym)',
                                'parking' => 'Area Parkir & Valet',
                            ])
                            ->default('pool')
                            ->native(false)
                            ->required(),
                        TextInput::make('opening_hours')
                            ->label('Jam Operasional')
                            ->default('07:00 - 21:00 WIB')
                            ->required(),
                        TextInput::make('sort_order')
                            ->label('Urutan Tampil')
                            ->numeric()
                            ->default(0)
                            ->required(),
                    ]),

                Section::make('Deskripsi & Foto Fasilitas')
                    ->columnSpanFull()
                    ->schema([
                        RichEditor::make('description')
                            ->label('Deskripsi Lengkap')
                            ->columnSpanFull(),
                        FileUpload::make('images')
                            ->label('Unggah Foto Fasilitas')
                            ->image()
                            ->multiple()
                            ->reorderable()
                            ->panelLayout('grid')
                            ->imagePreviewHeight('150')
                            ->disk('public')
                            ->directory('facilities')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
