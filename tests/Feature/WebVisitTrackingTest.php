<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Models\WebVisit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WebVisitTrackingTest extends TestCase
{
    use RefreshDatabase;

    public function test_plain_get_request_does_not_record_visit_directly(): void
    {
        Cache::flush();

        $response = $this->withHeaders([
            'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36',
            'X-Real-IP' => '127.0.0.1',
        ])->get('/');

        $response->assertStatus(200);
        $this->assertDatabaseCount('web_visits', 0);
    }

    public function test_js_beacon_records_real_human_visitor_with_isp_and_path(): void
    {
        Cache::flush();

        Http::fake([
            'http://ip-api.com/json/158.140.170.119*' => Http::response([
                'status' => 'success',
                'city' => 'Semarang',
                'regionName' => 'Central Java',
                'countryCode' => 'ID',
                'isp' => 'PT Telekomunikasi Indonesia',
                'org' => 'Telkom Indonesia',
                'as' => 'AS7713 PT Telekomunikasi Indonesia',
                'hosting' => false,
                'proxy' => false,
                'mobile' => false,
            ], 200),
        ]);

        $response = $this->withHeaders([
            'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36',
            'X-Real-IP' => '158.140.170.119',
            'Sec-Fetch-Site' => 'same-origin',
        ])->postJson('/_track/visit', [
            'path' => '/',
            'sw' => 1920,
            'sh' => 1080,
        ]);

        $response->assertNoContent();
        $this->assertDatabaseCount('web_visits', 1);

        $visit = WebVisit::query()->first();
        $this->assertSame('158.140.170.119', $visit->ip_address);
        $this->assertSame('Semarang, Central Java, ID', $visit->location);
        $this->assertSame('PT Telekomunikasi Indonesia', $visit->isp);
        $this->assertSame('Chrome 131', $visit->browser);
        $this->assertSame('Desktop • Windows 10/11', $visit->device);
        $this->assertSame('/', $visit->path);
    }

    public function test_bot_empty_or_outdated_user_agent_is_rejected(): void
    {
        Cache::flush();

        $badAgents = [
            'Googlebot/2.1 (+http://www.google.com/bot.html)',
            '',
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/78.0.3904.108 Safari/537.36',
            'python-requests/2.31.0',
        ];

        foreach ($badAgents as $ua) {
            $this->withHeaders([
                'User-Agent' => $ua,
                'X-Real-IP' => '127.0.0.1',
                'Sec-Fetch-Site' => 'same-origin',
            ])->postJson('/_track/visit', [
                'path' => '/',
                'sw' => 1366,
                'sh' => 768,
            ])->assertNoContent();
        }

        $this->assertDatabaseCount('web_visits', 0);
    }

    public function test_datacenter_or_proxy_ip_is_rejected(): void
    {
        Cache::flush();

        Http::fake([
            'http://ip-api.com/json/185.19.40.144*' => Http::response([
                'status' => 'success',
                'city' => 'Bucharest',
                'regionName' => 'Bucharest',
                'countryCode' => 'RO',
                'isp' => '1337 Services GmbH',
                'org' => '1337 Services GmbH',
                'as' => 'AS210558 1337 Services GmbH',
                'hosting' => true,
                'proxy' => false,
                'mobile' => false,
            ], 200),
            'http://ip-api.com/json/146.70.134.140*' => Http::response([
                'status' => 'success',
                'city' => 'Zurich',
                'regionName' => 'Zurich',
                'countryCode' => 'CH',
                'isp' => 'M247 Europe SRL',
                'org' => 'M247 Ltd',
                'as' => 'AS9009 M247 Europe SRL',
                'hosting' => true,
                'proxy' => true,
                'mobile' => false,
            ], 200),
        ]);

        foreach (['185.19.40.144', '146.70.134.140'] as $ip) {
            $this->withHeaders([
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36',
                'X-Real-IP' => $ip,
                'Sec-Fetch-Site' => 'same-origin',
            ])->postJson('/_track/visit', [
                'path' => '/',
                'sw' => 1920,
                'sh' => 1080,
            ])->assertNoContent();
        }

        $this->assertDatabaseCount('web_visits', 0);
    }

    public function test_prelaunch_indexing_controls_robots_txt_and_headers(): void
    {
        // Default: pre-launch (allow_search_indexing = '0')
        $robots = $this->get('/robots.txt');
        $robots->assertOk();
        $robots->assertSee("Disallow: /", false);

        $home = $this->get('/');
        $home->assertOk();
        $home->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive');
        $home->assertSee('<meta name="robots" content="noindex, nofollow, noarchive">', false);

        // Saat resmi publish (allow_search_indexing = '1')
        SiteSetting::setValue('allow_search_indexing', '1');

        $robotsPublished = $this->get('/robots.txt');
        $robotsPublished->assertOk();
        $robotsPublished->assertSee("Disallow: /admin", false);

        $homePublished = $this->get('/');
        $homePublished->assertOk();
        $homePublished->assertHeaderMissing('X-Robots-Tag');
        $homePublished->assertDontSee('<meta name="robots" content="noindex, nofollow, noarchive">', false);
    }

    public function test_prune_bot_visits_command_removes_bots_and_keeps_humans(): void
    {
        Cache::flush();

        Http::fake([
            'http://ip-api.com/json/158.140.170.119*' => Http::response([
                'status' => 'success',
                'city' => 'Semarang',
                'regionName' => 'Central Java',
                'countryCode' => 'ID',
                'isp' => 'PT Telekomunikasi Indonesia',
                'org' => 'Telkom Indonesia',
                'as' => 'AS7713',
                'hosting' => false,
                'proxy' => false,
            ], 200),
            'http://ip-api.com/json/45.148.10.134*' => Http::response([
                'status' => 'success',
                'city' => 'Amsterdam',
                'regionName' => 'North Holland',
                'countryCode' => 'NL',
                'isp' => 'Techoff Srv Limited',
                'org' => 'DMZHost',
                'as' => 'AS48090',
                'hosting' => true,
                'proxy' => false,
            ], 200),
        ]);

        // 1. Pengunjung manusia asli
        $human = WebVisit::query()->create([
            'ip_address' => '158.140.170.119',
            'location' => 'Semarang, Central Java, ID',
            'browser' => 'Chrome 131',
            'device' => 'Desktop • Windows 10/11',
            'path' => '/',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/131.0.0.0 Safari/537.36',
            'visited_at' => now(),
        ]);

        // 2. Bot Chrome 78
        WebVisit::query()->create([
            'ip_address' => '185.19.40.144',
            'location' => 'Bucharest, Bucharest, RO',
            'browser' => 'Chrome 78',
            'device' => 'Desktop • Windows 10/11',
            'path' => '/',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/78.0.3904.108 Safari/537.36',
            'visited_at' => now(),
        ]);

        // 3. Bot datacenter dengan UA modern
        WebVisit::query()->create([
            'ip_address' => '45.148.10.134',
            'location' => 'Amsterdam, North Holland, NL',
            'browser' => 'Firefox 133',
            'device' => 'Desktop • macOS',
            'path' => '/',
            'user_agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:133.0) Gecko/20100101 Firefox/133.0',
            'visited_at' => now(),
        ]);

        // Dry run tidak menghapus apa pun
        $this->artisan('visits:prune-bots', ['--dry-run' => true])
            ->assertExitCode(0);
        $this->assertDatabaseCount('web_visits', 3);

        // Force menghapus 2 bot & mempertahankan 1 manusia + memperkaya ISP
        $this->artisan('visits:prune-bots', ['--force' => true])
            ->assertExitCode(0);

        $this->assertDatabaseCount('web_visits', 1);
        $this->assertDatabaseHas('web_visits', [
            'id' => $human->id,
            'isp' => 'PT Telekomunikasi Indonesia',
        ]);
    }
}
