<?php

namespace App\Filament\Resources\Inquiries\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class InquiryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Permintaan Reservasi')
                    ->columns(3)
                    ->columnSpanFull()
                    ->schema([
                        Select::make('inquiry_type')
                            ->label('Jenis Permintaan')
                            ->options([
                                'room' => 'Reservasi Kamar',
                                'mice' => 'Ballroom / MICE / Wedding',
                                'dining' => 'Reservasi Meja Restoran',
                                'promo' => 'Klaim Promo',
                                'general' => 'Pertanyaan Umum',
                            ])
                            ->default('room')
                            ->native(false)
                            ->required(),
                        TextInput::make('reference_name')
                            ->label('Layanan / Kamar Dipilih'),
                        Select::make('status')
                            ->label('Status Tindak Lanjut')
                            ->options([
                                'baru' => 'Baru Masuk',
                                'dihubungi' => 'Sudah Dihubungi',
                                'terkonfirmasi' => 'Terkonfirmasi',
                                'batal' => 'Dibatalkan',
                            ])
                            ->default('baru')
                            ->native(false)
                            ->required(),
                        TextInput::make('guest_name')
                            ->label('Nama Lengkap Tamu')
                            ->required(),
                        TextInput::make('guest_phone')
                            ->label('Nomor WhatsApp')
                            ->tel()
                            ->required(),
                        TextInput::make('guest_email')
                            ->label('Email Tamu')
                            ->email(),
                        DatePicker::make('check_in')
                            ->label('Tanggal Check-in')
                            ->native(false),
                        DatePicker::make('check_out')
                            ->label('Tanggal Check-out')
                            ->native(false),
                        TextInput::make('guests_count')
                            ->label('Jumlah Tamu')
                            ->suffix('Orang')
                            ->numeric()
                            ->default(2)
                            ->required(),
                        Textarea::make('notes')
                            ->label('Catatan Tambahan Tamu')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
