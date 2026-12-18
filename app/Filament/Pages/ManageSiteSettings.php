<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Storage;
use Livewire\WithFileUploads;

class ManageSiteSettings extends Page
{
    use WithFileUploads;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-swatch';
    protected static string|\UnitEnum|null $navigationGroup = 'Pengaturan Website';
    protected static ?string $navigationLabel = 'Tema & Pengaturan Website';
    protected static ?string $title = 'Pengaturan Website, Tema & Visibilitas Publik';
    protected static ?int $navigationSort = 1;
    protected string $view = 'filament.pages.manage-site-settings';

    public string $site_name = '';
    public string $site_tagline = '';
    public ?string $site_logo = null;
    public $site_logo_upload = null;
    public bool $show_brand_text_with_logo = true;
    public string $active_theme = 'grandmaster-signature';
    public string $whatsapp_number = '';
    public string $hotel_phone = '';
    public string $hotel_email = '';
    public string $hotel_address = '';
    public string $maps_embed_url = '';

    // Tautan Media Sosial
    public string $instagram_url = '';
    public string $facebook_url = '';
    public string $tiktok_url = '';
    public string $youtube_url = '';

    // Video Showcase YouTube (1 Kolom Penuh)
    public string $youtube_video_title = '';
    public string $youtube_video_subtitle = '';
    public string $youtube_video_url = '';

    // Kontrol Visibilitas Semua Section & Komponen Publik
    public bool $allow_search_indexing = false;
    public bool $vis_hero_inquiry = true;
    public bool $vis_rooms = true;
    public bool $vis_youtube_video = true;
    public bool $vis_tour_360 = true;
    public bool $vis_mice = true;
    public bool $vis_dining = true;
    public bool $vis_facilities = true;
    public bool $vis_promos = true;
    public bool $vis_galleries = true;
    public bool $vis_testimonials = true;
    public bool $vis_location = true;
    public bool $vis_floating_wa = true;

    public const VISIBILITY_ITEMS = [
        'vis_hero_inquiry' => ['Quick Inquiry Bar di Hero', 'Form cek tanggal & tipe kamar di bagian atas Hero'],
        'vis_rooms' => ['Kamar & Suite Pilihan', 'Katalog kamar di beranda & menu navigasi'],
        'vis_youtube_video' => ['Video Showcase YouTube (1 Kolom Penuh)', 'Video profil hotel layar penuh di beranda'],
        'vis_tour_360' => ['Tour 360° & Street View', 'Banner interaktif di beranda & menu navigasi'],
        'vis_mice' => ['Ballroom, Meeting & Wedding (MICE)', 'Kartu venue MICE & tautan navigasi'],
        'vis_dining' => ['Dining, Restoran & Lounge', 'Outlet kuliner & menu unggulan'],
        'vis_facilities' => ['Fasilitas Hotel Lengkap', 'Waterpark, Spa, Gym & Area Parkir'],
        'vis_promos' => ['Promo & Paket Spesial', 'Penawaran promo aktif & tombol klaim WA'],
        'vis_galleries' => ['Galeri Foto Interaktif', 'Filter galeri foto hotel per kategori'],
        'vis_testimonials' => ['Testimoni Tamu', 'Kartu ulasan tamu terverifikasi'],
        'vis_location' => ['Peta Lokasi & Kontak Purwodadi', 'Peta Google Maps & info alamat lengkap'],
        'vis_floating_wa' => ['Tombol Floating WhatsApp', 'Tombol hijau chat WA melayang di pojok kanan bawah'],
    ];

    public static function canAccess(): bool
    {
        return auth()->user()?->hasPermission('site_settings') ?? false;
    }

    public function mount(): void
    {
        $this->site_name = SiteSetting::getValue('site_name', 'Grand Master Hotel Purwodadi') ?? '';
        $this->site_tagline = SiteSetting::getValue('site_tagline', 'Kemewahan Elegan di Jantung Kota Purwodadi') ?? '';
        $this->site_logo = SiteSetting::getValue('site_logo');
        $this->show_brand_text_with_logo = SiteSetting::getValue('show_brand_text_with_logo', '1') === '1';
        $this->active_theme = SiteSetting::getValue('active_theme', 'grandmaster-signature') ?? 'grandmaster-signature';
        $this->whatsapp_number = SiteSetting::getValue('whatsapp_number', '6281234567890') ?? '';
        $this->hotel_phone = SiteSetting::getValue('hotel_phone', '(0292) 421888') ?? '';
        $this->hotel_email = SiteSetting::getValue('hotel_email', 'reservasi@grandmasterpurwodadi.com') ?? '';
        $this->hotel_address = SiteSetting::getValue('hotel_address', '') ?? '';
        $this->maps_embed_url = SiteSetting::getValue('maps_embed_url', '') ?? '';

        $this->instagram_url = SiteSetting::getValue('instagram_url', '') ?? '';
        $this->facebook_url = SiteSetting::getValue('facebook_url', '') ?? '';
        $this->tiktok_url = SiteSetting::getValue('tiktok_url', '') ?? '';
        $this->youtube_url = SiteSetting::getValue('youtube_url', '') ?? '';

        $this->youtube_video_title = SiteSetting::getValue('youtube_video_title', 'Pesona Kemewahan Grand Master Hotel Purwodadi') ?? '';
        $this->youtube_video_subtitle = SiteSetting::getValue('youtube_video_subtitle', '') ?? '';
        $this->youtube_video_url = SiteSetting::getValue('youtube_video_url', '') ?? '';
        $this->allow_search_indexing = SiteSetting::getValue('allow_search_indexing', '0') === '1';

        foreach (array_keys(self::VISIBILITY_ITEMS) as $visKey) {
            $this->{$visKey} = SiteSetting::getValue($visKey, '1') === '1';
        }
    }

    public function enableAllVisibility(): void
    {
        foreach (array_keys(self::VISIBILITY_ITEMS) as $visKey) {
            $this->{$visKey} = true;
        }
    }

    public function removeSiteLogo(): void
    {
        if ($this->site_logo && Storage::disk('public')->exists($this->site_logo)) {
            Storage::disk('public')->delete($this->site_logo);
        }

        $this->site_logo = null;
        $this->site_logo_upload = null;
        SiteSetting::setValue('site_logo', null);

        Notification::make()
            ->title('Logo publik dihapus')
            ->body('Website publik kembali menggunakan badge inisial GM.')
            ->success()
            ->send();
    }

    public function save(): void
    {
        $this->validate([
            'site_name' => ['required', 'string', 'max:200'],
            'site_tagline' => ['required', 'string', 'max:255'],
            'site_logo_upload' => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp,svg', 'max:2048'],
            'active_theme' => ['required', 'in:grandmaster-signature,quiet-luxury,dark-royal,modern-tropical'],
            'whatsapp_number' => ['required', 'string', 'max:30'],
            'hotel_phone' => ['nullable', 'string', 'max:50'],
            'hotel_email' => ['nullable', 'email', 'max:150'],
            'hotel_address' => ['nullable', 'string', 'max:500'],
            'maps_embed_url' => ['nullable', 'string', 'max:1000'],
            'instagram_url' => ['nullable', 'url', 'max:300'],
            'facebook_url' => ['nullable', 'url', 'max:300'],
            'tiktok_url' => ['nullable', 'url', 'max:300'],
            'youtube_url' => ['nullable', 'url', 'max:300'],
            'youtube_video_title' => ['nullable', 'string', 'max:200'],
            'youtube_video_subtitle' => ['nullable', 'string', 'max:400'],
            'youtube_video_url' => ['nullable', 'url', 'max:400'],
        ]);

        if ($this->site_logo_upload) {
            if ($this->site_logo && Storage::disk('public')->exists($this->site_logo)) {
                Storage::disk('public')->delete($this->site_logo);
            }

            $storedPath = Storage::disk('public')->putFile('site-assets', $this->site_logo_upload);
            $this->site_logo = $storedPath ?: null;
            $this->site_logo_upload = null;
            SiteSetting::setValue('site_logo', $this->site_logo);
        }

        foreach ([
            'site_name', 'site_tagline', 'active_theme', 'whatsapp_number',
            'hotel_phone', 'hotel_email', 'hotel_address', 'maps_embed_url',
            'instagram_url', 'facebook_url', 'tiktok_url', 'youtube_url',
            'youtube_video_title', 'youtube_video_subtitle', 'youtube_video_url',
        ] as $key) {
            SiteSetting::setValue($key, $this->{$key});
        }

        SiteSetting::setValue('show_brand_text_with_logo', $this->show_brand_text_with_logo ? '1' : '0');
        SiteSetting::setValue('allow_search_indexing', $this->allow_search_indexing ? '1' : '0');

        foreach (array_keys(self::VISIBILITY_ITEMS) as $visKey) {
            SiteSetting::setValue($visKey, $this->{$visKey} ? '1' : '0');
        }

        Notification::make()
            ->title('Pengaturan, Tema, Sosmed & Video Disimpan!')
            ->body('Perubahan langsung aktif pada website publik Grand Master Hotel Purwodadi.')
            ->success()
            ->send();
    }
}
