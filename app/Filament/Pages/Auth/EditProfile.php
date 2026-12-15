<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\EditProfile as BaseEditProfile;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;

class EditProfile extends BaseEditProfile
{
    public static function getLabel(): string
    {
        return 'Profil Saya';
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->inlineLabel(false)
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
                                    ->imageCropAspectRatio('3:4')
                                    ->automaticallyResizeImagesMode('cover')
                                    ->automaticallyCropImagesToAspectRatio()
                                    ->automaticallyResizeImagesToWidth('750')
                                    ->automaticallyResizeImagesToHeight('1000')
                                    ->automaticallyUpscaleImagesWhenResizing(false)
                                    ->panelLayout('compact')
                                    ->panelAspectRatio('3:4')
                                    ->imagePreviewHeight('245')
                                    ->openable()
                                    ->visibility('public')
                                    ->alignCenter()
                                    ->disk('public')
                                    ->directory('avatars')
                                    ->extraFieldWrapperAttributes(['class' => 'gm-portrait-avatar-wrap']),
                                View::make('filament.components.profile-summary'),
                            ]),

                        Section::make('Informasi Profil & Keamanan Akun')
                            ->description('Perbarui nama, email, nomor HP, atau ganti kata sandi Anda.')
                            ->columnSpan([
                                'default' => 1,
                                'lg' => 8,
                            ])
                            ->columns(1)
                            ->schema([
                                $this->getNameFormComponent()->label('Nama Lengkap'),
                                $this->getEmailFormComponent()->label('Alamat Email'),
                                TextInput::make('phone')
                                    ->label('Nomor WhatsApp / HP')
                                    ->tel()
                                    ->placeholder('0812xxxxxxxx'),
                                $this->getPasswordFormComponent()->label('Kata Sandi Baru'),
                                $this->getPasswordConfirmationFormComponent()->label('Konfirmasi Kata Sandi Baru'),
                                $this->getCurrentPasswordFormComponent()->label('Kata Sandi Saat Ini'),
                            ]),
                    ]),
            ]);
    }
}
