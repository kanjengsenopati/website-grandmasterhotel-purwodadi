<?php

namespace App\Http\Middleware;

use App\Models\WebVisit;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class TrackWebVisit
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $request->isMethod('GET') || $request->expectsJson()) {
            return $response;
        }

        try {
            if (! Schema::hasTable('web_visits')) {
                return $response;
            }

            $userAgent = (string) ($request->userAgent() ?? '');
            if ($this->isBot($userAgent)) {
                return $response;
            }

            // Hindari duplikasi pencatatan saat user refresh berulang dalam 5 menit pada path yang sama
            $sessionKey = 'visited_' . md5($request->path());
            $lastRecorded = $request->session()->get($sessionKey);
            if ($lastRecorded && now()->timestamp - (int) $lastRecorded < 300) {
                return $response;
            }

            $request->session()->put($sessionKey, now()->timestamp);

            WebVisit::query()->create([
                'ip_address' => $request->ip() ?? '127.0.0.1',
                'location' => $this->resolveLocation($request),
                'browser' => $this->detectBrowser($userAgent),
                'device' => $this->detectDevice($userAgent),
                'path' => '/' . ltrim($request->path(), '/'),
                'user_agent' => substr($userAgent, 0, 500),
                'visited_at' => now(),
            ]);
        } catch (\Throwable) {
            // Jangan sampai error pencatatan analitik mengganggu halaman publik
        }

        return $response;
    }

    private function isBot(string $ua): bool
    {
        return (bool) preg_match('/bot|crawl|spider|slurp|curl|wget|headless/i', $ua);
    }

    private function resolveLocation(Request $request): string
    {
        $country = $request->header('CF-IPCountry') ?: $request->header('X-Country-Code');
        if ($country && $country !== 'XX') {
            return 'Indonesia (' . strtoupper($country) . ')';
        }

        $ip = $request->ip();
        if ($ip === '127.0.0.1' || $ip === '::1') {
            return 'Purwodadi, ID (Lokal)';
        }

        return 'Purwodadi / Jawa Tengah, ID';
    }

    private function detectBrowser(string $ua): string
    {
        return match (true) {
            str_contains($ua, 'Edg/') => 'Microsoft Edge',
            str_contains($ua, 'OPR/') || str_contains($ua, 'Opera') => 'Opera',
            str_contains($ua, 'Chrome/') && ! str_contains($ua, 'Edg/') => 'Google Chrome',
            str_contains($ua, 'Firefox/') => 'Mozilla Firefox',
            str_contains($ua, 'Safari/') && ! str_contains($ua, 'Chrome/') => 'Safari',
            default => 'Browser Lainnya',
        };
    }

    private function detectDevice(string $ua): string
    {
        $type = match (true) {
            preg_match('/iPad|Tablet/i', $ua) === 1 => 'Tablet',
            preg_match('/Mobile|Android|iPhone/i', $ua) === 1 => 'Mobile',
            default => 'Desktop',
        };

        $os = match (true) {
            str_contains($ua, 'Windows') => 'Windows',
            str_contains($ua, 'Android') => 'Android',
            str_contains($ua, 'iPhone') || str_contains($ua, 'iPad') => 'iOS',
            str_contains($ua, 'Mac OS') => 'macOS',
            str_contains($ua, 'Linux') => 'Linux',
            default => 'Lainnya',
        };

        return $type . ' • ' . $os;
    }
}
