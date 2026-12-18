<?php

namespace App\Providers;

use App\Models\Room;
use App\Models\SiteSetting;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (config('database.default') === 'sqlite') {
            try {
                DB::statement('PRAGMA journal_mode=WAL;');
            } catch (\Throwable) {
                // Abaikan jika database belum dibuat saat build awal
            }
        }

        Event::listen(Login::class, function (Login $event): void {
            $user = $event->user;
            if ($user instanceof \App\Models\User) {
                $user->forceFill(['last_login_at' => now()])->saveQuietly();
            }
        });

        View::composer(['hotel.*', 'layouts.*'], function ($view) {
            $settings = [];
            try {
                if (Schema::hasTable('site_settings')) {
                    $settings = SiteSetting::query()->pluck('value', 'key')->toArray();
                }
            } catch (\Throwable) {
                $settings = [];
            }

            $navRooms = [];
            try {
                if (Schema::hasTable('rooms')) {
                    $navRooms = Room::query()
                        ->orderBy('sort_order')
                        ->get(['id', 'name', 'category', 'size_sqm', 'max_guests', 'price_per_night'])
                        ->map(fn ($r) => [
                            'id' => $r->id,
                            'name' => $r->name,
                            'category' => $r->category,
                            'size_sqm' => (int) $r->size_sqm,
                            'max_guests' => (int) $r->max_guests,
                            'price' => (int) $r->price_per_night,
                        ])
                        ->values()
                        ->all();
                }
            } catch (\Throwable) {
                $navRooms = [];
            }

            $view->with('navRooms', $navRooms);
            $view->with('siteSettings', array_merge([
                'site_name' => 'Grand Master Hotel Purwodadi',
                'site_tagline' => 'Kemewahan Elegan di Jantung Kota Purwodadi',
                'site_logo' => null,
                'show_brand_text_with_logo' => '1',
                'active_theme' => 'grandmaster-signature',
                'whatsapp_number' => '6281234567890',
                'hotel_phone' => '(0292) 421888',
                'hotel_email' => 'reservasi@grandmasterpurwodadi.com',
                'hotel_address' => 'Jl. Gajah Mada No. 10, Purwodadi, Kabupaten Grobogan, Jawa Tengah 58111',
                'maps_embed_url' => 'https://www.google.com/maps?q=Purwodadi+Grobogan+Jawa+Tengah&output=embed',
                'instagram_url' => 'https://instagram.com/grandmasterhotelpurwodadi',
                'facebook_url' => 'https://facebook.com/grandmasterhotelpurwodadi',
                'tiktok_url' => 'https://tiktok.com/@grandmasterpurwodadi',
                'youtube_url' => 'https://youtube.com/@grandmasterhotelpurwodadi',
                'youtube_video_title' => 'Pesona Kemewahan Grand Master Hotel Purwodadi',
                'youtube_video_subtitle' => 'Saksikan cuplikan suasana hotel, fasilitas Grand Ballroom, Lagoon Waterpark, dan pengalaman menginap berkelas.',
                'youtube_video_url' => 'https://www.youtube.com/watch?v=aqz-KE-bpKQ',
                'vis_hero_inquiry' => '1',
                'vis_rooms' => '1',
                'vis_youtube_video' => '1',
                'vis_tour_360' => '1',
                'vis_mice' => '1',
                'vis_dining' => '1',
                'vis_facilities' => '1',
                'vis_promos' => '1',
                'vis_galleries' => '1',
                'vis_testimonials' => '1',
                'vis_location' => '1',
                'vis_floating_wa' => '1',
            ], $settings));
        });
    }
}
