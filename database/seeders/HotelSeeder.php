<?php

namespace Database\Seeders;

use App\Models\DiningVenue;
use App\Models\Facility;
use App\Models\Gallery;
use App\Models\MiceVenue;
use App\Models\Promo;
use App\Models\Role;
use App\Models\Room;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\User;
use App\Models\VirtualTourScene;
use App\Models\WebVisit;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class HotelSeeder extends Seeder
{
    public function run(): void
    {
        // 3 Role Bawaan (Permission Matrix Dinamis)
        $superAdminRole = Role::query()->updateOrCreate(
            ['slug' => 'super-admin'],
            [
                'name' => 'Super Admin',
                'description' => 'Akses penuh ke seluruh modul, manajemen pengguna, role, dan pengaturan website.',
                'permissions' => array_keys(Role::MODULES),
                'is_system' => true,
            ]
        );

        Role::query()->updateOrCreate(
            ['slug' => 'marketing'],
            [
                'name' => 'Marketing & Konten',
                'description' => 'Mengelola kamar, MICE, dining, fasilitas, promo, tour 360°, galeri, testimoni, dan leads reservasi.',
                'permissions' => ['inquiries', 'rooms', 'mice', 'dining', 'facilities', 'promos', 'virtual_tours', 'galleries', 'testimonials'],
                'is_system' => true,
            ]
        );

        Role::query()->updateOrCreate(
            ['slug' => 'front-office'],
            [
                'name' => 'Front Office & Reservasi',
                'description' => 'Fokus memantau dan menindaklanjuti permintaan reservasi WhatsApp dari tamu.',
                'permissions' => ['inquiries'],
                'is_system' => true,
            ]
        );

        // Admin Default (Super Admin)
        User::query()->updateOrCreate(
            ['email' => 'admin@grandmasterpurwodadi.com'],
            [
                'role_id' => $superAdminRole->id,
                'name' => 'Admin Grand Master',
                'phone' => '081234567890',
                'is_active' => true,
                'password' => Hash::make('password'),
            ]
        );

        // Pengaturan Website, Dynamic Theme & Visibilitas Publik
        $settings = [
            'site_name' => 'Grand Master Hotel Purwodadi',
            'site_tagline' => 'Kemewahan Elegan di Jantung Kota Purwodadi',
            'active_theme' => 'grandmaster-signature', // grandmaster-signature | quiet-luxury | dark-royal | modern-tropical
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
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::setValue($key, $value);
        }

        // Virtual Tour 360° & Street View VR Scenes (6 Area Publik + 1 Interior Kamar)
        VirtualTourScene::query()->updateOrCreate(
            ['slug' => 'main-gate'],
            [
                'title' => 'Gerbang Masuk Utama',
                'category' => 'Area Publik',
                'panorama_image' => '/images/panoramas/main-gate.jpg',
                'description' => 'Akses gerbang masuk megah Grand Master Hotel Purwodadi dengan jalur kendaraan lebar, taman tropis asri, dan pos keamanan 24 jam.',
                'initial_yaw' => 0,
                'initial_pitch' => 0,
                'hotspots' => [
                    ['pitch' => -14, 'yaw' => 0, 'text' => 'Maju ke Area Parkir & Drop-Off', 'target_slug' => 'parking-dropoff'],
                ],
                'is_default' => true,
                'sort_order' => 1,
            ]
        );

        VirtualTourScene::query()->updateOrCreate(
            ['slug' => 'parking-dropoff'],
            [
                'title' => 'Area Parkir & Drop-Off',
                'category' => 'Area Publik',
                'panorama_image' => '/images/panoramas/parking-dropoff.jpg',
                'description' => 'Area parkir luas berkapasitas 300+ kendaraan dan kanopi drop-off lobi dengan layanan valet gratis 24 jam.',
                'initial_yaw' => 5,
                'initial_pitch' => 0,
                'hotspots' => [
                    ['pitch' => -14, 'yaw' => 5, 'text' => 'Masuk ke Grand Lobby & Reception', 'target_slug' => 'grand-lobby'],
                    ['pitch' => -14, 'yaw' => 175, 'text' => 'Kembali ke Gerbang Masuk Utama', 'target_slug' => 'main-gate'],
                ],
                'is_default' => false,
                'sort_order' => 2,
            ]
        );

        $lobbyScene = VirtualTourScene::query()->updateOrCreate(
            ['slug' => 'grand-lobby'],
            [
                'title' => 'Grand Lobby & Reception',
                'category' => 'Area Publik',
                'panorama_image' => '/images/panoramas/grand-lobby.jpg',
                'description' => 'Ruang lobi megah berlangit-langit tinggi dengan sentuhan marmer Italia dan layanan concierge 24 jam.',
                'initial_yaw' => 10,
                'initial_pitch' => 0,
                'hotspots' => [
                    ['pitch' => -13, 'yaw' => -35, 'text' => 'Ke The Master Dining Restaurant', 'target_slug' => 'master-dining'],
                    ['pitch' => -13, 'yaw' => 35, 'text' => 'Ke Grand Master Ballroom', 'target_slug' => 'grand-ballroom'],
                    ['pitch' => -13, 'yaw' => 105, 'text' => 'Ke Lagoon Pool & Waterpark', 'target_slug' => 'lagoon-pool'],
                    ['pitch' => -14, 'yaw' => 180, 'text' => 'Keluar ke Area Parkir & Drop-Off', 'target_slug' => 'parking-dropoff'],
                ],
                'is_default' => false,
                'sort_order' => 3,
            ]
        );

        VirtualTourScene::query()->updateOrCreate(
            ['slug' => 'master-dining'],
            [
                'title' => 'The Master Dining Restaurant',
                'category' => 'Area Publik',
                'panorama_image' => '/images/panoramas/master-dining.jpg',
                'description' => 'Restoran utama berkonsep ruang luas dengan open-kitchen, sajian Nusantara fine dining & internasional.',
                'initial_yaw' => 0,
                'initial_pitch' => 0,
                'hotspots' => [
                    ['pitch' => -14, 'yaw' => 55, 'text' => 'Menuju Lagoon Pool & Waterpark', 'target_slug' => 'lagoon-pool'],
                    ['pitch' => -14, 'yaw' => -120, 'text' => 'Kembali ke Grand Lobby', 'target_slug' => 'grand-lobby'],
                ],
                'is_default' => false,
                'sort_order' => 4,
            ]
        );

        $ballroomScene = VirtualTourScene::query()->updateOrCreate(
            ['slug' => 'grand-ballroom'],
            [
                'title' => 'Grand Master Ballroom',
                'category' => 'Area Publik',
                'panorama_image' => '/images/panoramas/grand-ballroom.jpg',
                'description' => 'Ballroom tanpa pilar berkapasitas hingga 1.000 tamu untuk resepsi pernikahan mewah dan konferensi nasional.',
                'initial_yaw' => -15,
                'initial_pitch' => 2,
                'hotspots' => [
                    ['pitch' => -14, 'yaw' => 90, 'text' => 'Menuju Lagoon Pool & Waterpark', 'target_slug' => 'lagoon-pool'],
                    ['pitch' => -14, 'yaw' => -110, 'text' => 'Kembali ke Grand Lobby', 'target_slug' => 'grand-lobby'],
                ],
                'is_default' => false,
                'sort_order' => 5,
            ]
        );

        VirtualTourScene::query()->updateOrCreate(
            ['slug' => 'lagoon-pool'],
            [
                'title' => 'Lagoon Pool & Waterpark',
                'category' => 'Area Publik',
                'panorama_image' => '/images/panoramas/lagoon-pool.jpg',
                'description' => 'Area kolam renang dewasa, waterpark keluarga, dan cabana santai di tengah taman tropis.',
                'initial_yaw' => 25,
                'initial_pitch' => 0,
                'hotspots' => [
                    ['pitch' => -14, 'yaw' => -55, 'text' => 'Ke The Master Dining Restaurant', 'target_slug' => 'master-dining'],
                    ['pitch' => -14, 'yaw' => -130, 'text' => 'Kembali ke Grand Lobby', 'target_slug' => 'grand-lobby'],
                ],
                'is_default' => false,
                'sort_order' => 6,
            ]
        );

        $suiteScene = VirtualTourScene::query()->updateOrCreate(
            ['slug' => 'executive-suite'],
            [
                'title' => 'Executive Suite 360°',
                'category' => 'Kamar & Suite',
                'panorama_image' => '/images/panoramas/executive-suite.jpg',
                'description' => 'Suite luas 54 m² dengan ruang tamu terpisah, jendela panorama kota Purwodadi, dan kamar mandi marmer.',
                'initial_yaw' => 0,
                'initial_pitch' => 0,
                'hotspots' => [
                    ['pitch' => -12, 'yaw' => 120, 'text' => 'Keluar ke Grand Lobby', 'target_slug' => 'grand-lobby'],
                ],
                'is_default' => false,
                'sort_order' => 7,
            ]
        );

        // Kamar & Suite
        $rooms = [
            [
                'name' => 'Deluxe King Room',
                'slug' => 'deluxe-king-room',
                'category' => 'Deluxe',
                'price_per_night' => 750000,
                'size_sqm' => 32,
                'max_guests' => 2,
                'bed_type' => '1 King Bed / Twin Bed',
                'short_description' => 'Kamar elegan bernuansa hangat dengan pemandangan kota Purwodadi dan sarapan untuk 2 orang.',
                'description' => 'Dirancang untuk kenyamanan pebisnis maupun keluarga, Deluxe King Room memadukan interior kayu hangat, pencahayaan lembut, Smart TV 50 inci, meja kerja ergonomis, serta kamar mandi dengan rain shower.',
                'amenities' => ['Sarapan 2 Orang', 'Wi-Fi Kecepatan Tinggi', 'Smart TV 50"', 'Rain Shower', 'Coffee & Tea Maker', 'Akses Kolam Renang'],
                'images' => ['https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=1200&q=80'],
                'virtual_tour_scene_id' => $suiteScene->id,
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Grand Deluxe Pool View',
                'slug' => 'grand-deluxe-pool-view',
                'category' => 'Deluxe',
                'price_per_night' => 950000,
                'size_sqm' => 38,
                'max_guests' => 3,
                'bed_type' => '1 King Bed + Sofa Bed',
                'short_description' => 'Balkon privat menghadap langsung ke Lagoon Pool dengan ruang istirahat lebih lega.',
                'description' => 'Nikmati suasana pagi yang menenangkan dari balkon pribadi menghadap kolam renang tropis. Dilengkapi sofa bed nyaman, minibar pilihan, dan akses gratis ke area waterpark.',
                'amenities' => ['Balkon Pool View', 'Sarapan 2 Orang', 'Akses Waterpark', 'Minibar', 'Smart TV 55"', 'Bathrobe Premium'],
                'images' => ['https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=1200&q=80'],
                'virtual_tour_scene_id' => $suiteScene->id,
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Executive Suite',
                'slug' => 'executive-suite',
                'category' => 'Suite',
                'price_per_night' => 1450000,
                'size_sqm' => 54,
                'max_guests' => 3,
                'bed_type' => '1 Super King Bed',
                'short_description' => 'Ruang tamu terpisah, bathtub marmer, mesin kopi espresso, dan akses Executive Lounge.',
                'description' => 'Executive Suite menghadirkan privasi penuh dengan ruang tamu terpisah untuk pertemuan bisnis kecil atau bersantai bersama keluarga. Dilengkapi bathtub marmer elegan dan perlengkapan mandi mewah.',
                'amenities' => ['Ruang Tamu Terpisah', 'Bathtub Marmer', 'Mesin Espresso', 'Executive Lounge', 'Late Check-out*', 'Sarapan 2 Orang'],
                'images' => ['https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=1200&q=80'],
                'virtual_tour_scene_id' => $suiteScene->id,
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Presidential Suite',
                'slug' => 'presidential-suite',
                'category' => 'Suite',
                'price_per_night' => 3200000,
                'size_sqm' => 96,
                'max_guests' => 4,
                'bed_type' => '1 Super King Bed + Ruang Makan Privat',
                'short_description' => 'Puncak kemewahan di lantai tertinggi dengan layanan butler pribadi dan pemandangan panoramik.',
                'description' => 'Suite paling eksklusif di Grand Master Hotel Purwodadi. Menawarkan ruang keluarga megah, ruang makan privat untuk 6 orang, jacuzzi pribadi, serta layanan butler 24 jam.',
                'amenities' => ['Layanan Butler 24 Jam', 'Ruang Makan Privat', 'Jacuzzi & Bathtub', 'Antar-Jemput VIP', 'Sarapan In-Room', 'Akses Penuh Fasilitas'],
                'images' => ['https://images.unsplash.com/photo-1631049307264-da0ec9d70304?auto=format&fit=crop&w=1200&q=80'],
                'virtual_tour_scene_id' => $suiteScene->id,
                'is_featured' => true,
                'sort_order' => 4,
            ],
        ];

        foreach ($rooms as $room) {
            Room::query()->updateOrCreate(['slug' => $room['slug']], $room);
        }

        // MICE & Wedding Venues
        $miceVenues = [
            [
                'name' => 'Grand Master Ballroom',
                'slug' => 'grand-master-ballroom',
                'type' => 'ballroom',
                'capacity_theater' => 1000,
                'capacity_banquet' => 650,
                'price_start' => 25000000,
                'description' => 'Ballroom tanpa pilar terbesar di Purwodadi dengan langit-langit setinggi 8 meter, lampu kristal megah, videotron LED raksasa, dan sistem audio konser.',
                'features' => ['Tanpa Pilar', 'Videotron LED 6x3m', 'Ruang VIP & Bridal Suite', 'Sound System Profesional', 'Parkir Khusus 300+ Mobil'],
                'images' => ['https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&fit=crop&w=1200&q=80'],
                'virtual_tour_scene_id' => $ballroomScene->id,
                'sort_order' => 1,
            ],
            [
                'name' => 'Grobogan Executive Meeting Room',
                'slug' => 'grobogan-executive-meeting-room',
                'type' => 'meeting',
                'capacity_theater' => 120,
                'capacity_banquet' => 80,
                'price_start' => 4500000,
                'description' => 'Ruang rapat korporat modern dengan tata cahaya fleksibel, koneksi internet fiber dedicated, dan paket coffee break premium.',
                'features' => ['Proyektor Laser 4K', 'Wi-Fi Dedicated', 'Papan Tulis & Flipchart', '2x Coffee Break & Lunch'],
                'images' => ['https://images.unsplash.com/photo-1431540015161-0bf868a2d407?auto=format&fit=crop&w=1200&q=80'],
                'virtual_tour_scene_id' => $lobbyScene->id,
                'sort_order' => 2,
            ],
            [
                'name' => 'Royal Wedding Package',
                'slug' => 'royal-wedding-package',
                'type' => 'wedding',
                'capacity_theater' => 800,
                'capacity_banquet' => 500,
                'price_start' => 68000000,
                'description' => 'Paket pernikahan lengkap all-in termasuk dekorasi mewah, katering bintang 5, menginap di Presidential Suite untuk pengantin, dan test food gratis.',
                'features' => ['Gratis Presidential Suite 2 Malam', 'Katering 500 Pax', 'Dekorasi & Lighting', 'MC & Live Music', 'Gratis Foto Pre-Wedding di Area Hotel'],
                'images' => ['https://images.unsplash.com/photo-1511795409834-ef04bbd61622?auto=format&fit=crop&w=1200&q=80'],
                'virtual_tour_scene_id' => $ballroomScene->id,
                'sort_order' => 3,
            ],
        ];

        foreach ($miceVenues as $venue) {
            MiceVenue::query()->updateOrCreate(['slug' => $venue['slug']], $venue);
        }

        // Dining Venues
        $dinings = [
            [
                'name' => 'The Master Dining Restaurant',
                'slug' => 'the-master-dining-restaurant',
                'opening_hours' => '06:00 - 22:00 WIB',
                'cuisine_type' => 'Nusantara Fine Dining & Internasional',
                'description' => 'Restoran utama dengan konsep open-kitchen yang menyajikan hidangan autentik Jawa Tengah kelas atas serta pilihan steak dan pasta internasional.',
                'signature_menus' => ['Swike Purwodadi Heritage', 'Iga Bakar Madu Grand Master', 'Australian Ribeye Steak', 'Nasi Liwet Royal Keraton'],
                'images' => ['https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1200&q=80'],
                'sort_order' => 1,
            ],
            [
                'name' => 'Crown Sky Lounge & Coffee Bar',
                'slug' => 'crown-sky-lounge',
                'opening_hours' => '10:00 - 23:30 WIB',
                'cuisine_type' => 'Artisan Coffee, Mocktails & Pastry',
                'description' => 'Tempat bersantai elegan untuk pertemuan bisnis santai maupun menikmati senja kota Purwodadi ditemani kopi single-origin dan pastry segar.',
                'signature_menus' => ['Signature Grobogan Cold Brew', 'Royal Gold Mocktail', 'Artisan Croissant & Gelato', 'Afternoon High Tea Set'],
                'images' => ['https://images.unsplash.com/photo-1559339352-11d035aa65de?auto=format&fit=crop&w=1200&q=80'],
                'sort_order' => 2,
            ],
        ];

        foreach ($dinings as $dining) {
            DiningVenue::query()->updateOrCreate(['slug' => $dining['slug']], $dining);
        }

        // Fasilitas Hotel
        $facilities = [
            [
                'name' => 'Lagoon Pool & Family Waterpark',
                'slug' => 'lagoon-pool-waterpark',
                'category' => 'waterpark',
                'opening_hours' => '07:00 - 18:00 WIB',
                'description' => 'Kolam renang bergaya resor lengkap dengan wahana seluncuran air keluarga, kolam anak aman, dan gazebo santai.',
                'images' => ['https://images.unsplash.com/photo-1576013551627-0cc20b96c2a7?auto=format&fit=crop&w=1200&q=80'],
                'sort_order' => 1,
            ],
            [
                'name' => 'Saraswati Royal Spa & Wellness',
                'slug' => 'saraswati-royal-spa',
                'category' => 'spa',
                'opening_hours' => '09:00 - 22:00 WIB',
                'description' => 'Perawatan tubuh tradisional Jawa dan aromaterapi modern oleh terapis bersertifikat untuk mengembalikan kebugaran Anda.',
                'images' => ['https://images.unsplash.com/photo-1544161515-4ab6ce6db874?auto=format&fit=crop&w=1200&q=80'],
                'sort_order' => 2,
            ],
            [
                'name' => 'Master Fitness Center',
                'slug' => 'master-fitness-center',
                'category' => 'gym',
                'opening_hours' => '06:00 - 21:00 WIB',
                'description' => 'Pusat kebugaran modern dengan peralatan kardio dan angkat beban berstandar internasional, gratis untuk seluruh tamu menginap.',
                'images' => ['https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=1200&q=80'],
                'sort_order' => 3,
            ],
            [
                'name' => 'Area Parkir Luas & Valet 24 Jam',
                'slug' => 'area-parkir-valet',
                'category' => 'parking',
                'opening_hours' => '24 Jam',
                'description' => 'Lahan parkir terpadu berkapasitas lebih dari 300 kendaraan dengan keamanan CCTV 24 jam serta layanan valet gratis.',
                'images' => ['https://images.unsplash.com/photo-1506521781263-d8422e82f27a?auto=format&fit=crop&w=1200&q=80'],
                'sort_order' => 4,
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::query()->updateOrCreate(['slug' => $facility['slug']], $facility);
        }

        // Promo & Special Offers
        $promos = [
            [
                'title' => 'Paket Staycation Keluarga Akhir Pekan',
                'slug' => 'staycation-keluarga-akhir-pekan',
                'badge' => 'Hemat 20%',
                'price_label' => 'Mulai Rp 899.000 / malam',
                'valid_until' => now()->addMonths(2)->toDateString(),
                'description' => 'Menginap di Grand Deluxe Pool View termasuk sarapan untuk 2 dewasa + 2 anak, akses gratis Waterpark, dan voucher Dining Rp 100.000.',
                'terms' => 'Berlaku untuk check-in Jumat hingga Minggu. Reservasi minimal H-1 via WhatsApp resmi.',
                'image' => 'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1200&q=80',
                'is_active' => true,
            ],
            [
                'title' => 'Early Bird Corporate Meeting Package',
                'slug' => 'corporate-meeting-package',
                'badge' => 'Korporat & MICE',
                'price_label' => 'Rp 225.000 / pax',
                'valid_until' => now()->addMonths(3)->toDateString(),
                'description' => 'Paket Full-Day Meeting termasuk 2x coffee break, makan siang prasmanan, penggunaan ruang rapat 8 jam, dan fasilitas audio-visual lengkap.',
                'terms' => 'Minimal pemesanan 30 peserta.',
                'image' => 'https://images.unsplash.com/photo-1505373877841-8d25f7d46678?auto=format&fit=crop&w=1200&q=80',
                'is_active' => true,
            ],
        ];

        foreach ($promos as $promo) {
            Promo::query()->updateOrCreate(['slug' => $promo['slug']], $promo);
        }

        // Galeri Foto
        $galleries = [
            ['title' => 'Fasad Megah Grand Master Hotel', 'category' => 'Hotel', 'image' => '/images/grandmaster-facade.jpg', 'sort_order' => 1],
            ['title' => 'Interior Executive Suite', 'category' => 'Kamar', 'image' => 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=1000&q=80', 'sort_order' => 2],
            ['title' => 'Grand Master Ballroom Setup', 'category' => 'Ballroom', 'image' => 'https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&fit=crop&w=1000&q=80', 'sort_order' => 3],
            ['title' => 'Suasana The Master Dining', 'category' => 'Dining', 'image' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1000&q=80', 'sort_order' => 4],
            ['title' => 'Lagoon Pool di Sore Hari', 'category' => 'Fasilitas', 'image' => 'https://images.unsplash.com/photo-1576013551627-0cc20b96c2a7?auto=format&fit=crop&w=1000&q=80', 'sort_order' => 5],
            ['title' => 'Relaksasi Saraswati Spa', 'category' => 'Fasilitas', 'image' => 'https://images.unsplash.com/photo-1544161515-4ab6ce6db874?auto=format&fit=crop&w=1000&q=80', 'sort_order' => 6],
        ];

        foreach ($galleries as $item) {
            Gallery::query()->updateOrCreate(['title' => $item['title']], $item);
        }

        // Testimoni Tamu
        $testimonials = [
            [
                'guest_name' => 'dr. Hendra Wijaya',
                'guest_origin' => 'Semarang',
                'rating' => 5,
                'comment' => 'Hotel terbaik di Purwodadi! Kamar Executive Suite sangat luas dan bersih, sarapannya lengkap, dan pelayanan stafnya benar-benar berkelas bintang lima.',
                'is_published' => true,
            ],
            [
                'guest_name' => 'Rina & Dimas Pratama',
                'guest_origin' => 'Purwodadi',
                'rating' => 5,
                'comment' => 'Resepsi pernikahan kami di Grand Master Ballroom berjalan sangat megah. Fitur Tour 360° di website sangat membantu keluarga kami dari luar kota melihat lokasi sebelumnya.',
                'is_published' => true,
            ],
            [
                'guest_name' => 'Budi Santoso, M.M.',
                'guest_origin' => 'Surakarta',
                'rating' => 5,
                'comment' => 'Sangat direkomendasikan untuk acara gathering korporat. Ruang meeting modern, parkir luas, dan proses reservasi via WhatsApp sangat responsif.',
                'is_published' => true,
            ],
        ];

        foreach ($testimonials as $t) {
            Testimonial::query()->updateOrCreate(['guest_name' => $t['guest_name']], $t);
        }

        // Data Awal Pengunjung Website (90 Hari Terakhir) jika masih kosong
        if (WebVisit::query()->count() === 0) {
            $locations = [
                'Purwodadi, Jawa Tengah',
                'Semarang, Jawa Tengah',
                'Solo, Jawa Tengah',
                'Yogyakarta, DIY',
                'Jakarta, DKI Jakarta',
                'Surabaya, Jawa Timur',
                'Kudus, Jawa Tengah',
            ];
            $browsers = ['Google Chrome', 'Safari', 'Microsoft Edge', 'Mozilla Firefox'];
            $devices = ['Mobile • Android', 'Mobile • iOS', 'Desktop • Windows', 'Desktop • macOS'];
            $paths = ['/', '/kamar/deluxe-king-room', '/kamar/grand-deluxe-pool-view', '/tour-360'];

            $rows = [];
            for ($day = 89; $day >= 0; $day--) {
                $visitsCount = $day < 7 ? random_int(14, 28) : random_int(6, 20);
                for ($v = 0; $v < $visitsCount; $v++) {
                    $visitedAt = now()->subDays($day)->setHour(random_int(7, 23))->setMinute(random_int(0, 59))->setSecond(random_int(0, 59));
                    $rows[] = [
                        'ip_address' => random_int(103, 182) . '.' . random_int(10, 250) . '.' . random_int(1, 254) . '.' . random_int(2, 250),
                        'location' => $locations[array_rand($locations)],
                        'browser' => $browsers[array_rand($browsers)],
                        'device' => $devices[array_rand($devices)],
                        'path' => $paths[array_rand($paths)],
                        'user_agent' => 'Seeded-Analytics/1.0',
                        'visited_at' => $visitedAt,
                        'created_at' => $visitedAt,
                        'updated_at' => $visitedAt,
                    ];
                }
            }

            foreach (array_chunk($rows, 200) as $chunk) {
                WebVisit::query()->insert($chunk);
            }
        }
    }
}
