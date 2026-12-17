<?php

namespace App\Filament\Resources\Roles\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class RolesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Role')
                    ->weight('bold')
                    ->searchable(),
                TextColumn::make('description')
                    ->label('Deskripsi')
                    ->limit(36),
                TextColumn::make('permissions_summary')
                    ->label('Modul Diizinkan')
                    ->state(fn ($record): string => count($record->permissions ?? []) . ' Modul')
                    ->badge()
                    ->color('primary'),
                TextColumn::make('users_count')
                    ->label('Pengguna')
                    ->counts('users')
                    ->suffix(' Akun')
                    ->sortable(),
                IconColumn::make('is_system')
                    ->label('Bawaan')
                    ->boolean()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([])
            ->recordActions([
                EditAction::make(),
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
