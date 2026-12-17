<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make([
                    'default' => 1,
                    'lg' => 12,
                ])
                    ->columnSpanFull()
                    ->schema([
                        Section::make('Foto Profil')
                            ->description('Klik atau seret foto untuk memperbarui avatar.')
                            ->columnSpan([
                                'default' => 1,
                                'lg' => 4,
                            ])
                            ->extraAttributes([
                                'class' => 'gm-profile-left-card',
                                'style' => 'align-self: start;',
                            ])
                            ->schema([
                                FileUpload::make('avatar')
                                    ->hiddenLabel()
                                    ->image()
                                    ->imageEditor()
                                    ->imageCropAspectRatio('1:1')
                                    ->automaticallyResizeImagesMode('cover')
                                    ->automaticallyCropImagesToAspectRatio()
                                    ->automaticallyResizeImagesToWidth('750')
                                    ->automaticallyResizeImagesToHeight('750')
                                    ->automaticallyUpscaleImagesWhenResizing(false)
                                    ->panelLayout('compact')
                                    ->panelAspectRatio('1:1')
                                    ->imagePreviewHeight('190')
                                    ->openable()
                                    ->visibility('public')
                                    ->alignCenter()
                                    ->disk('public')
                                    ->directory('avatars')
                                    ->extraFieldWrapperAttributes(['class' => 'gm-portrait-avatar-wrap']),
                                View::make('filament.components.profile-summary')
                                    ->visible(fn ($record): bool => $record !== null),
                            ]),

                        Section::make('Data Akun & Role Pengguna')
                            ->description('Lengkapi identitas pengguna, role akses, dan pengaturan keamanan akun.')
                            ->columnSpan([
                                'default' => 1,
                                'lg' => 8,
                            ])
                            ->columns(1)
                            ->schema([
                                TextInput::make('name')
                                    ->label('Nama Lengkap')
                                    ->required(),
                                TextInput::make('email')
                                    ->label('Alamat Email')
                                    ->email()
                                    ->unique(ignoreRecord: true)
                                    ->required(),
                                TextInput::make('phone')
                                    ->label('Nomor WhatsApp / HP')
                                    ->tel()
                                    ->placeholder('0812xxxxxxxx'),
                                Select::make('role_id')
                                    ->label('Role / Jabatan')
                                    ->relationship('role', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->native(false)
                                    ->required(),
                                TextInput::make('password')
                                    ->label('Kata Sandi')
                                    ->password()
                                    ->revealable()
                                    ->dehydrateStateUsing(fn (?string $state): ?string => filled($state) ? Hash::make($state) : null)
                                    ->dehydrated(fn (?string $state): bool => filled($state))
                                    ->required(fn (string $operation): bool => $operation === 'create')
                                    ->helperText('Kosongkan saat ubah data jika tidak ingin mengganti sandi.'),
                                Toggle::make('is_active')
                                    ->label('Akun Aktif')
                                    ->default(true)
                                    ->required(),
                            ]),
                    ]),
            ]);
    }
}
