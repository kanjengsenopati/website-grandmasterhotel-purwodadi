<?php

namespace App\Filament\Resources\Testimonials\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TestimonialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Ulasan Tamu')
                    ->columns(3)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('guest_name')
                            ->label('Nama Tamu')
                            ->required(),
                        TextInput::make('guest_origin')
                            ->label('Asal Kota')
                            ->default('Purwodadi')
                            ->required(),
                        Select::make('rating')
                            ->label('Penilaian Bintang')
                            ->options([
                                5 => '★★★★★ (5 Bintang)',
                                4 => '★★★★ (4 Bintang)',
                                3 => '★★★ (3 Bintang)',
                                2 => '★★ (2 Bintang)',
                                1 => '★ (1 Bintang)',
                            ])
                            ->default(5)
                            ->native(false)
                            ->required(),
                        Textarea::make('comment')
                            ->label('Isi Komentar / Testimoni')
                            ->rows(3)
                            ->required()
                            ->columnSpanFull(),
                        Toggle::make('is_published')
                            ->label('Tampilkan di Website Publik')
                            ->default(true)
                            ->required(),
                    ]),
            ]);
    }
}
