<?php

namespace App\Filament\Resources\Promos\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class PromoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Promo & Penawaran')
                    ->columns(3)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('title')
                            ->label('Judul Promo')
                            ->live(debounce: 250)
                            ->afterStateUpdated(fn ($set, ?string $state) => $set('slug', Str::slug((string) $state)))
                            ->required(),
                        TextInput::make('slug')
                            ->label('Slug URL')
                            ->helperText('Otomatis mengikuti Nama/Judul')
                            ->required(),
                        TextInput::make('badge')
                            ->label('Label Badge')
                            ->default('Penawaran Spesial')
                            ->required(),
                        TextInput::make('price_label')
                            ->label('Label Harga')
                            ->placeholder('Contoh: Mulai Rp 899.000 / malam'),
                        DatePicker::make('valid_until')
                            ->label('Berlaku Hingga')
                            ->native(false),
                        Toggle::make('is_active')
                            ->label('Promo Aktif')
                            ->default(true)
                            ->required(),
                    ]),

                Section::make('Deskripsi, Syarat & Banner Promo')
                    ->columnSpanFull()
                    ->schema([
                        RichEditor::make('description')
                            ->label('Deskripsi Promo')
                            ->columnSpanFull(),
                        RichEditor::make('terms')
                            ->label('Syarat & Ketentuan')
                            ->columnSpanFull(),
                        FileUpload::make('image')
                            ->label('Unggah Gambar Banner Promo')
                            ->image()
                            ->disk('public')
                            ->directory('promos')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
