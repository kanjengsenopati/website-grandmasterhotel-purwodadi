<?php

namespace App\Filament\Widgets;

use App\Models\Inquiry;
use App\Models\MiceVenue;
use App\Models\Promo;
use App\Models\Room;
use App\Models\VirtualTourScene;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class HotelStatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $newInquiries = Inquiry::query()->where('status', 'baru')->count();
        $totalRooms = Room::query()->count();
        $totalScenes = VirtualTourScene::query()->count();
        $activePromosMice = Promo::query()->where('is_active', true)->count() + MiceVenue::query()->count();

        return [
            Stat::make('Leads WhatsApp Baru', (string) $newInquiries)
                ->description('Menunggu tindak lanjut reservasi')
                ->descriptionIcon('heroicon-m-chat-bubble-left-right')
                ->color($newInquiries > 0 ? 'primary' : 'success'),

            Stat::make('Kamar & Suite Aktif', $totalRooms . ' Tipe')
                ->description('Katalog akomodasi publik')
                ->descriptionIcon('heroicon-m-building-office-2')
                ->color('success'),

            Stat::make('Titik Street View & 360°', $totalScenes . ' Lokasi')
                ->description('Area publik & interior kamar')
                ->descriptionIcon('heroicon-m-globe-alt')
                ->color('primary'),

            Stat::make('Promo & Paket MICE', $activePromosMice . ' Paket')
                ->description('Ballroom, Wedding & Staycation')
                ->descriptionIcon('heroicon-m-sparkles')
                ->color('success'),
        ];
    }
}
