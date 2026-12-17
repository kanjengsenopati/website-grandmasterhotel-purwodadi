<?php

namespace Tests\Feature;

use App\Models\WebVisit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class WebVisitTrackingTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_homepage_records_real_visitor_data(): void
    {
        Cache::flush();

        $response = $this->withHeaders([
            'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36',
            'X-Real-IP' => '127.0.0.1',
        ])->get('/');

        $response->assertStatus(200);

        $this->assertDatabaseCount('web_visits', 1);

        $visit = WebVisit::query()->first();
        $this->assertSame('127.0.0.1', $visit->ip_address);
        $this->assertSame('Jaringan Lokal', $visit->location);
        $this->assertSame('Chrome 131', $visit->browser);
        $this->assertSame('Desktop • Windows 10/11', $visit->device);
        $this->assertSame('/', $visit->path);
    }

    public function test_bot_user_agent_is_not_recorded_as_visitor(): void
    {
        Cache::flush();

        $this->withHeaders([
            'User-Agent' => 'Googlebot/2.1 (+http://www.google.com/bot.html)',
        ])->get('/');

        $this->assertDatabaseCount('web_visits', 0);
    }
}
