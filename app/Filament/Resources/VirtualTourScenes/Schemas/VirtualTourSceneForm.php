<?php

namespace App\Filament\Resources\VirtualTourScenes\Schemas;

use App\Models\VirtualTourScene;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class VirtualTourSceneForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Titik Street View / 360°')
                    ->columns(3)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('title')
                            ->label('Nama Titik Lokasi')
                            ->live(debounce: 250)
                            ->afterStateUpdated(fn ($set, ?string $state) => $set('slug', Str::slug((string) $state)))
                            ->required(),
                        TextInput::make('slug')
                            ->label('Slug URL')
                            ->helperText('Otomatis mengikuti Nama/Judul')
                            ->required(),
                        Select::make('category')
                            ->label('Kategori Area')
                            ->options([
                                'Area Publik' => 'Area Publik (Street View)',
                                'Kamar & Suite' => 'Interior Kamar & Suite',
                            ])
                            ->default('Area Publik')
                            ->native(false)
                            ->required(),
                        TextInput::make('initial_yaw')
                            ->label('Arah Awal Horizontal (Yaw)')
                            ->suffix('°')
                            ->numeric()
                            ->default(0)
                            ->required(),
                        TextInput::make('initial_pitch')
                            ->label('Sudut Awal Vertikal (Pitch)')
                            ->suffix('°')
                            ->numeric()
                            ->default(0)
                            ->required(),
                        TextInput::make('sort_order')
                            ->label('Urutan Tampil')
                            ->numeric()
                            ->default(0)
                            ->required(),
                        Toggle::make('is_default')
                            ->label('Jadikan Titik Awal Default')
                            ->required(),
                    ]),

                Section::make('Foto Panorama 360° & Preview Interaktif')
                    ->columnSpanFull()
                    ->schema([
                        View::make('filament.components.panorama-upload-guide')
                            ->columnSpanFull(),
                        FileUpload::make('panorama_image')
                            ->label('Unggah Foto Panorama 360° (Equirectangular 2:1)')
                            ->image()
                            ->acceptedFileTypes(['image/jpeg', 'image/webp', 'image/png'])
                            ->maxSize(8192)
                            ->disk('public')
                            ->directory('panoramas')
                            ->helperText('Wajib foto Equirectangular rasio 2:1. Disarankan 4096 × 2048 px (.jpg / .webp, 1–3 MB, maks. 8 MB) agar lancar di semua HP & Laptop.')
                            ->required()
                            ->columnSpanFull(),
                        View::make('filament.components.panorama-preview')
                            ->columnSpanFull(),
                        RichEditor::make('description')
                            ->label('Deskripsi Lokasi')
                            ->columnSpanFull(),
                    ]),

                Section::make('Panah Arah Street View (Plug & Play)')
                    ->description('Opsional — Jika dikosongkan, sistem otomatis menghubungkan panah jalan ke titik sebelum & sesudahnya sesuai Urutan Tampil.')
                    ->columnSpanFull()
                    ->schema([
                        Repeater::make('hotspots')
                            ->label('Daftar Panah Tujuan (Hotspot)')
                            ->columns(3)
                            ->addActionLabel('+ Tambah Panah Tujuan')
                            ->defaultItems(0)
                            ->schema([
                                Select::make('target_slug')
                                    ->label('Ruangan Tujuan')
                                    ->options(fn () => VirtualTourScene::query()->orderBy('sort_order')->pluck('title', 'slug')->toArray())
                                    ->searchable()
                                    ->native(false)
                                    ->live()
                                    ->afterStateUpdated(function ($set, $get, ?string $state) {
                                        if ($state && blank($get('text'))) {
                                            $title = VirtualTourScene::query()->where('slug', $state)->value('title');
                                            if ($title) {
                                                $set('text', 'Menuju ' . $title);
                                            }
                                        }
                                    })
                                    ->required(),
                                TextInput::make('text')
                                    ->label('Teks Label Panah')
                                    ->placeholder('Contoh: Maju ke Grand Lobby')
                                    ->required(),
                                Select::make('yaw')
                                    ->label('Arah Posisi Panah')
                                    ->options([
                                        0 => 'Depan (0°)',
                                        45 => 'Serong Kanan (45°)',
                                        90 => 'Kanan (90°)',
                                        135 => 'Belakang Kanan (135°)',
                                        180 => 'Belakang (180°)',
                                        -135 => 'Belakang Kiri (-135°)',
                                        -90 => 'Kiri (-90°)',
                                        -45 => 'Serong Kiri (-45°)',
                                    ])
                                    ->default(0)
                                    ->native(false)
                                    ->required(),
                                TextInput::make('pitch')
                                    ->label('Ketinggian Panah (Pitch)')
                                    ->numeric()
                                    ->default(-14)
                                    ->hidden(),
                            ])
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
