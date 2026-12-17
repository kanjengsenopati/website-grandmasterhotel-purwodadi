<?php

namespace App\Http\Middleware;

use App\Models\WebVisit;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class TrackWebVisit
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $request->isMethod('GET') || $request->expectsJson() || $response->getStatusCode() >= 400) {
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

            $ip = $this->resolveClientIp($request);
            $path = '/' . ltrim($request->path(), '/');

            // Anti-spam refresh: 1 kunjungan per IP + path dalam 60 detik
            $throttleKey = 'web_visit_' . md5($ip . '|' . $path);
            if (! Cache::add($throttleKey, true, now()->addSeconds(60))) {
                return $response;
            }

            WebVisit::query()->create([
                'ip_address' => $ip,
                'location' => $this->resolveRealLocation($request, $ip),
                'browser' => $this->detectBrowser($userAgent),
                'device' => $this->detectDevice($userAgent),
                'path' => $path,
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
        if ($ua === '') {
            return false;
        }

        return (bool) preg_match('/bot|crawl|spider|slurp|curl|wget|headless|lighthouse|pingdom|uptimerobot/i', $ua);
    }

    private function resolveClientIp(Request $request): string
    {
        $candidates = [
            $request->header('CF-Connecting-IP'),
            $request->header('X-Real-IP'),
            $request->header('X-Forwarded-For') ? trim(explode(',', (string) $request->header('X-Forwarded-For'))[0]) : null,
            $request->ip(),
        ];

        foreach ($candidates as $candidate) {
            if (is_string($candidate) && filter_var($candidate, FILTER_VALIDATE_IP)) {
                return $candidate;
            }
        }

        return '0.0.0.0';
    }

    private function resolveRealLocation(Request $request, string $ip): string
    {
        // 1. Jika di balik Cloudflare dan header lokasi tersedia
        $cfCity = $request->header('CF-IPCity');
        $cfRegion = $request->header('CF-Region');
        $cfCountry = $request->header('CF-IPCountry');
        if ($cfCity && $cfCountry && $cfCountry !== 'XX') {
            return collect([$cfCity, $cfRegion, strtoupper($cfCountry)])->filter()->implode(', ');
        }

        // 2. Cek apakah IP lokal / private network
        $isPublicIp = filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false;
        if (! $isPublicIp) {
            return 'Jaringan Lokal';
        }

        // 3. Lookup GeoIP real (di-cache 7 hari per IP agar sangat cepat & tidak membebani request)
        return Cache::remember('geoip_loc_' . md5($ip), now()->addDays(7), function () use ($ip): string {
            try {
                $res = Http::timeout(1.5)->get("http://ip-api.com/json/{$ip}", [
                    'fields' => 'status,city,regionName,countryCode',
                ]);

                if ($res->successful() && ($res->json('status') === 'success')) {
                    $parts = array_filter([
                        $res->json('city'),
                        $res->json('regionName'),
                        $res->json('countryCode'),
                    ]);

                    if ($parts !== []) {
                        return implode(', ', $parts);
                    }
                }
            } catch (\Throwable) {
                // Lanjut ke fallback
            }

            try {
                $fallback = Http::timeout(1.5)->get("https://ipwho.is/{$ip}");
                if ($fallback->successful() && ($fallback->json('success') === true)) {
                    $parts = array_filter([
                        $fallback->json('city'),
                        $fallback->json('region'),
                        $fallback->json('country_code'),
                    ]);

                    if ($parts !== []) {
                        return implode(', ', $parts);
                    }
                }
            } catch (\Throwable) {
                // Abaikan bila server offline / timeout
            }

            return 'Tidak Diketahui';
        });
    }

    private function detectBrowser(string $ua): string
    {
        if (preg_match('/Edg\/(\d+)/i', $ua, $m)) {
            return 'Edge ' . $m[1];
        }
        if (preg_match('/OPR\/(\d+)/i', $ua, $m)) {
            return 'Opera ' . $m[1];
        }
        if (preg_match('/SamsungBrowser\/(\d+)/i', $ua, $m)) {
            return 'Samsung Browser ' . $m[1];
        }
        if (preg_match('/Chrome\/(\d+)/i', $ua, $m) && ! str_contains($ua, 'Edg/')) {
            return 'Chrome ' . $m[1];
        }
        if (preg_match('/Firefox\/(\d+)/i', $ua, $m)) {
            return 'Firefox ' . $m[1];
        }
        if (preg_match('/Version\/(\d+).*Safari/i', $ua, $m)) {
            return 'Safari ' . $m[1];
        }
        if (str_contains($ua, 'Safari/')) {
            return 'Safari';
        }

        return 'Lainnya';
    }

    private function detectDevice(string $ua): string
    {
        $type = match (true) {
            preg_match('/iPad|Tablet|PlayBook|Silk/i', $ua) === 1 => 'Tablet',
            preg_match('/Mobile|Android|iPhone|iPod|BlackBerry|IEMobile/i', $ua) === 1 => 'Mobile',
            default => 'Desktop',
        };

        $os = match (true) {
            str_contains($ua, 'Windows NT 10.0') => 'Windows 10/11',
            str_contains($ua, 'Windows') => 'Windows',
            preg_match('/Android\s([\d\.]+)/i', $ua, $m) === 1 => 'Android ' . explode('.', $m[1])[0],
            str_contains($ua, 'Android') => 'Android',
            str_contains($ua, 'iPhone') => 'iPhone (iOS)',
            str_contains($ua, 'iPad') => 'iPadOS',
            str_contains($ua, 'Mac OS X') => 'macOS',
            str_contains($ua, 'Linux') => 'Linux',
            default => 'Lainnya',
        };

        return $type . ' • ' . $os;
    }
}
