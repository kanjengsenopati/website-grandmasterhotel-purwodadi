<?php

namespace Tests\Feature;

use App\Filament\Pages\ManageSiteSettings;
use App\Models\Role;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class SiteSettingsLogoTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_homepage_displays_uploaded_logo_and_favicon_and_falls_back_to_gm(): void
    {
        Storage::fake('public');

        // 1. Tanpa logo -> fallback ke badge GM
        $resDefault = $this->get('/');
        $resDefault->assertOk();
        $resDefault->assertDontSee('<link rel="icon"', false);
        $resDefault->assertSee('GM', false);

        // 2. Dengan logo tersimpan -> tampilkan img logo dan favicon
        $logoFile = UploadedFile::fake()->image('hotel-logo.png', 200, 200);
        $storedPath = Storage::disk('public')->putFile('site-assets', $logoFile);
        SiteSetting::setValue('site_logo', $storedPath);

        $expectedUrl = Storage::disk('public')->url($storedPath);

        $resWithLogo = $this->get('/');
        $resWithLogo->assertOk();
        $resWithLogo->assertSee('<link rel="icon" href="' . $expectedUrl . '">', false);
        $resWithLogo->assertSee($expectedUrl, false);
        $resWithLogo->assertSee('object-contain', false);
        $resWithLogo->assertSee('Hotel Purwodadi', false);

        // 3. Toggle teks brand di samping logo = OFF ('0')
        SiteSetting::setValue('show_brand_text_with_logo', '0');

        $resLogoOnly = $this->get('/');
        $resLogoOnly->assertOk();
        $resLogoOnly->assertSee($expectedUrl, false);
        $resLogoOnly->assertDontSee('>Hotel Purwodadi<', false);
        $resLogoOnly->assertDontSee('★★★★★ Destinasi Premium Purwodadi', false);
    }

    public function test_manage_site_settings_can_upload_and_remove_public_logo(): void
    {
        Storage::fake('public');

        $role = Role::query()->create([
            'name' => 'Super Admin',
            'slug' => 'super-admin',
            'permissions' => ['site_settings'],
            'is_system' => true,
        ]);

        $user = User::factory()->create(['role_id' => $role->id]);
        $this->actingAs($user);

        $logo = UploadedFile::fake()->image('grandmaster-logo.png', 256, 256);

        $component = Livewire::test(ManageSiteSettings::class)
            ->set('site_logo_upload', $logo)
            ->set('show_brand_text_with_logo', false)
            ->call('save')
            ->assertHasNoErrors();

        $savedPath = SiteSetting::getValue('site_logo');
        $this->assertNotNull($savedPath);
        $this->assertStringStartsWith('site-assets/', $savedPath);
        $this->assertSame('0', SiteSetting::getValue('show_brand_text_with_logo'));
        Storage::disk('public')->assertExists($savedPath);

        // Hapus logo
        $component->call('removeSiteLogo');

        $this->assertNull(SiteSetting::getValue('site_logo'));
        Storage::disk('public')->assertMissing($savedPath);
    }
}
