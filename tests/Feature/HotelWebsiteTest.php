<?php

namespace Tests\Feature;

use App\Filament\Pages\Auth\CustomLogin;
use App\Models\SiteSetting;
use Database\Seeders\HotelSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class HotelWebsiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(HotelSeeder::class);
    }

    public function test_public_pages_render_successfully(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Grand Master Hotel Purwodadi')
            ->assertSee('Deluxe King Room')
            ->assertSee('Grand Master Ballroom')
            ->assertSee('Tour 360°');

        $this->get('/kamar/deluxe-king-room')
            ->assertOk()
            ->assertSee('Deluxe King Room')
            ->assertSee('Rp 750.000');

        $this->get('/tour-360')
            ->assertOk()
            ->assertSee('Virtual Tour & Street View Hotel', false)
            ->assertSee('Gerbang Masuk Utama');

        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('Selamat Datang Kembali')
            ->assertSee('Grand Master Hotel Purwodadi');
    }

    public function test_dynamic_theme_switcher_updates_public_html_attribute(): void
    {
        foreach (['grandmaster-signature', 'quiet-luxury', 'dark-royal', 'modern-tropical'] as $theme) {
            SiteSetting::setValue('active_theme', $theme);

            $this->get('/')
                ->assertOk()
                ->assertSee('data-hotel-theme="' . $theme . '"', false);
        }
    }

    public function test_inquiry_is_saved_to_sqlite_and_redirects_to_whatsapp(): void
    {
        $response = $this->post('/inquiry', [
            'inquiry_type' => 'room',
            'reference_name' => 'Executive Suite',
            'guest_name' => 'Budi Santoso',
            'guest_phone' => '081299988877',
            'check_in' => '2026-12-20',
            'check_out' => '2026-12-22',
            'guests_count' => 2,
            'notes' => 'Minta lantai atas',
        ]);

        $response->assertRedirect();
        $this->assertStringStartsWith('https://wa.me/6281234567890?text=', (string) $response->headers->get('Location'));

        $this->assertDatabaseHas('inquiries', [
            'guest_name' => 'Budi Santoso',
            'reference_name' => 'Executive Suite',
            'status' => 'baru',
        ]);
    }

    public function test_admin_can_login_via_custom_filament_login_page(): void
    {
        Livewire::test(CustomLogin::class)
            ->set('data.email', 'admin@grandmasterpurwodadi.com')
            ->set('data.password', 'password')
            ->call('authenticate')
            ->assertHasNoErrors()
            ->assertRedirect();

        $this->assertAuthenticated();
    }

    public function test_virtual_tour_edit_uses_repeater_without_object_string_error_and_auto_links_new_scenes(): void
    {
        $user = \App\Models\User::query()->firstOrFail();

        $this->actingAs($user)
            ->get('/admin/virtual-tour-scenes/1/edit')
            ->assertOk()
            ->assertDontSee('[object Object]')
            ->assertSee('Daftar Panah Tujuan (Hotspot)')
            ->assertSee('Preview Interaktif 360°')
            ->assertSee('Panduan Teknis Foto Tour 360°');

        $this->actingAs($user)
            ->get('/admin/manage-site-settings')
            ->assertOk()
            ->assertSee('Pilih Tema Tampilan Publik')
            ->assertSee('Grand Master Signature')
            ->assertSee('Identitas Hotel');

        \App\Models\VirtualTourScene::query()->create([
            'title' => 'Taman Rooftop',
            'slug' => 'taman-rooftop',
            'category' => 'Area Publik',
            'panorama_image' => '/images/panoramas/lagoon-pool.jpg',
            'sort_order' => 99,
        ]);

        $this->get('/tour-360/taman-rooftop')
            ->assertOk()
            ->assertSee('Kembali ke Lagoon Pool');
    }

    public function test_user_management_roles_and_profile_render_for_super_admin(): void
    {
        $superAdmin = \App\Models\User::query()->where('email', 'admin@grandmasterpurwodadi.com')->firstOrFail();

        $this->actingAs($superAdmin)->get('/admin/users')->assertOk()->assertSee('Manajemen Pengguna');
        $this->actingAs($superAdmin)->get('/admin/roles')->assertOk()->assertSee('Role & Hak Akses');
        $this->actingAs($superAdmin)->get('/admin/profile')->assertOk()->assertSee('Informasi Profil');
    }

    public function test_non_super_admin_role_access_is_restricted(): void
    {
        $frontOfficeRole = \App\Models\Role::query()->where('slug', 'front-office')->firstOrFail();
        $staff = \App\Models\User::query()->create([
            'role_id' => $frontOfficeRole->id,
            'name' => 'Resepsionis FO',
            'email' => 'fo@grandmasterpurwodadi.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'is_active' => true,
        ]);

        $this->actingAs($staff)->get('/admin/inquiries')->assertOk();
        $this->actingAs($staff)->get('/admin/users')->assertForbidden();
        $this->actingAs($staff)->get('/admin/manage-site-settings')->assertForbidden();
    }

    public function test_public_visibility_toggles_hide_sections_and_floating_wa(): void
    {
        SiteSetting::setValue('vis_promos', '0');
        SiteSetting::setValue('vis_testimonials', '0');
        SiteSetting::setValue('vis_floating_wa', '0');

        $this->get('/')
            ->assertOk()
            ->assertDontSee('Promo & Paket Spesial')
            ->assertDontSee('Kata Tamu Kami')
            ->assertDontSee('Chat WhatsApp');
    }

    public function test_youtube_video_section_social_footer_and_visibility_toggle(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('youtube-nocookie.com/embed/aqz-KE-bpKQ')
            ->assertSee('Ikuti Kami di Media Sosial')
            ->assertSee('Instagram')
            ->assertSee('Facebook')
            ->assertSee('TikTok')
            ->assertSee('YouTube');

        SiteSetting::setValue('vis_youtube_video', '0');

        $this->get('/')
            ->assertOk()
            ->assertDontSee('youtube-nocookie.com/embed/aqz-KE-bpKQ');
    }

    public function test_inquiry_modal_renders_multiselect_room_checkboxes_with_rates(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Pilih Jenis Kamar (Bisa Lebih Dari 1)')
            ->assertSee('Deluxe King Room')
            ->assertSee('Executive Suite')
            ->assertSee('Presidential Suite');

        $multiRoomRef = '2× Executive Suite (Rp 1.450.000/mlm), 1× Deluxe King Room (Rp 750.000/mlm) • 2 malam • Est. Rp 7.300.000';
        $response = $this->post('/inquiry', [
            'inquiry_type' => 'room',
            'reference_name' => $multiRoomRef,
            'guest_name' => 'Siti Rahayu',
            'guest_phone' => '081234561234',
            'check_in' => '2026-12-20',
            'check_out' => '2026-12-22',
            'guests_count' => 4,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('inquiries', [
            'guest_name' => 'Siti Rahayu',
            'reference_name' => $multiRoomRef,
        ]);
    }
}
