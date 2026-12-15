<?php

namespace App\Filament\Resources\Roles\Schemas;

use App\Models\Role;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class RoleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Role & Jabatan')
                    ->columns(3)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Role')
                            ->placeholder('Contoh: Supervisor MICE')
                            ->live(debounce: 250)
                            ->afterStateUpdated(fn ($set, ?string $state) => $set('slug', Str::slug((string) $state)))
                            ->required(),
                        TextInput::make('slug')
                            ->label('Slug URL')
                            ->helperText('Otomatis mengikuti Nama Role')
                            ->required(),
                        TextInput::make('description')
                            ->label('Deskripsi Tugas Singkat')
                            ->placeholder('Deskripsi cakupan tanggung jawab role ini'),
                    ]),

                Section::make('Matriks Hak Akses Modul')
                    ->description('Centang modul Admin Panel yang boleh diakses oleh pengguna dengan role ini.')
                    ->columnSpanFull()
                    ->schema([
                        CheckboxList::make('permissions')
                            ->label('Daftar Modul Diizinkan')
                            ->options(Role::MODULES)
                            ->columns(3)
                            ->bulkToggleable()
                            ->gridDirection('row')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
