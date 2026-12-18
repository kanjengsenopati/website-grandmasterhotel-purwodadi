<?php

namespace App\Filament\Widgets;

use App\Models\WebVisit;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestVisitorsTable extends TableWidget
{
    protected static ?int $sort = 3;

    protected int | string | array $columnSpan = 'full';

    protected static ?string $heading = 'Log Kunjungan Pengunjung Web (Real-Time)';

    public function table(Table $table): Table
    {
        return $table
            ->query(WebVisit::query()->latest('visited_at'))
            ->poll('30s')
            ->defaultPaginationPageOption(10)
            ->emptyStateHeading('Belum ada kunjungan web tercatat')
            ->emptyStateDescription('Data akan muncul otomatis secara real-time saat pengunjung membuka website publik.')
            ->columns([
                TextColumn::make('no')
                    ->label('No Urut')
                    ->rowIndex(),
                TextColumn::make('visited_at')
                    ->label('Jam Kunjungan')
                    ->dateTime('d M Y, H:i:s')
                    ->timezone('Asia/Jakarta')
                    ->sortable(),
                TextColumn::make('location')
                    ->label('Lokasi')
                    ->searchable()
                    ->placeholder('-'),
                TextColumn::make('isp')
                    ->label('ISP / Jaringan')
                    ->searchable()
                    ->placeholder('-')
                    ->limit(32)
                    ->tooltip(fn ($record) => $record->isp),
                TextColumn::make('path')
                    ->label('Halaman')
                    ->badge()
                    ->color('gray')
                    ->searchable()
                    ->placeholder('/'),
                TextColumn::make('browser')
                    ->label('Browser')
                    ->badge()
                    ->color('info')
                    ->searchable(),
                TextColumn::make('device')
                    ->label('Device')
                    ->searchable(),
                TextColumn::make('ip_address')
                    ->label('IP Address')
                    ->fontFamily('mono')
                    ->copyable()
                    ->searchable(),
            ]);
    }
}
