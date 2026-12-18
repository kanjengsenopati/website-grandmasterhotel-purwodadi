<?php

namespace App\Services;

use App\Models\WebVisit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;

class VisitorTrackingService
{
    private const BOT_UA_PATTERN = '/bot|crawl|spider|slurp|curl|wget|headless|lighthouse|pingdom|uptimerobot|python|aiohttp|httpx|go-http-client|java\/|okhttp|axios|node-fetch|libwww|scrapy|selenium|playwright|puppeteer|phantomjs|ahrefs|semrush|mj12bot|dotbot|bytespider|gptbot|claudebot|ccbot|censys|shodan|zgrab|masscan|nmap|nikto|nuclei|sqlmap|nessus|acunetix|qualys|facebookexternalhit|whatsapp|telegrambot|discordbot|slackbot|applebot|bingpreview/i';

    /**
     * Daftar penyedia datacenter/VPS/VPN/scanner umum sebagai lapisan cadangan
     * selain flag hosting/proxy dari API GeoIP.
     *
     * @var list<string>
     */
    private const DATACENTER_KEYWORDS = [
        '1337 services',
        'm247',
        'dmzhost',
        'techoff',
        'nask',
        'google cloud',
        'google llc',
        'amazon.com',
        'amazon data services',
        'amazon web services',
        'aws',
        'digitalocean',
        'hetzner',
        'ovh',
        'vultr',
        'choopa',
        'linode',
        'akamai connected cloud',
        'leaseweb',
        'contabo',
        'alibaba',
        'tencent',
        'oracle cloud',
        'microsoft azure',
        'microsoft corporation',
        'cloudflare',
        'fastly',
        'datacamp',
        'serverius',
        'packethub',
        'hostinger',
        'scaleway',
        'upcloud',
        'kamatera',
        'frantech',
        'buyvm',
        'psychz',
        'quadranet',
        'cogent',
        'g-core',
        'cdn77',
        'nordvpn',
        'expressvpn',
        'protonvpn',
        'mullvad',
        'surfshark',
        'privatelayer',
    ];

    public function recordHumanVisit(Request $request, string $path): bool
    {
        if (! Schema::hasTable('web_visits')) {
            return false;
        }

        // Validasi header Sec-Fetch-Site bila dikirim oleh browser modern
        $secFetchSite = strtolower((string) $request->header('Sec-Fetch-Site', ''));
        if ($secFetchSite !== '' && $secFetchSite !== 'same-origin') {
            return false;
        }

        $userAgent = trim((string) ($request->userAgent() ?? ''));
        if ($this->detectBotReasonFromUserAgent($userAgent) !== null) {
            return false;
        }

        $ip = $this->resolveClientIp($request);
        $geo = $this->resolveGeoInfo($ip, $request);

        if ($geo['is_datacenter']) {
            return false;
        }

        $normalizedPath = '/' . ltrim($path, '/');

        // Anti-spam refresh: 1 kunjungan per IP + path dalam 60 detik
        $throttleKey = 'web_visit_' . md5($ip . '|' . $normalizedPath);
        if (! Cache::add($throttleKey, true, now()->addSeconds(60))) {
            return false;
        }

        $payload = [
            'ip_address' => $ip,
            'location' => $geo['location'],
            'browser' => $this->detectBrowser($userAgent),
            'device' => $this->detectDevice($userAgent),
            'path' => substr($normalizedPath, 0, 255),
            'user_agent' => substr($userAgent, 0, 500),
            'visited_at' => now(),
        ];

        if (Schema::hasColumn('web_visits', 'isp')) {
            $payload['isp'] = $geo['isp'];
        }

        WebVisit::query()->create($payload);

        return true;
    }

    /**
     * Mengembalikan alasan mengapa User-Agent dianggap bot, atau null jika valid.
     */
    public function detectBotReasonFromUserAgent(string $ua): ?string
    {
        $ua = trim($ua);

        if ($ua === '') {
            return 'User-Agent kosong';
        }

        if (preg_match(self::BOT_UA_PATTERN, $ua, $match) === 1) {
            return 'Pola bot/scanner: ' . $match[0];
        }

        // Browser Chrome sangat usang (< v90, rilis sebelum 2021) — sering dipakai spoofed scanner seperti Chrome 78
        if (preg_match('/Chrome\/(\d+)/i', $ua, $m) === 1 && (int) $m[1] < 90) {
            return 'Versi Chrome usang/spoofed (Chrome ' . $m[1] . ')';
        }

        // Browser Firefox sangat usang (< v90)
        if (preg_match('/Firefox\/(\d+)/i', $ua, $m) === 1 && (int) $m[1] < 90) {
            return 'Versi Firefox usang/spoofed (Firefox ' . $m[1] . ')';
        }

        return null;
    }

    public function resolveClientIp(Request $request): string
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

    /**
     * @return array{location: string, isp: ?string, is_datacenter: bool, reason: ?string}
     */
    public function resolveGeoInfo(string $ip, ?Request $request = null): array
    {
        $isPublicIp = filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false;
        if (! $isPublicIp) {
            return [
                'location' => 'Jaringan Lokal',
                'isp' => 'Jaringan Lokal',
                'is_datacenter' => false,
                'reason' => null,
            ];
        }

        $cfLocation = null;
        if ($request !== null) {
            $cfCity = $request->header('CF-IPCity');
            $cfRegion = $request->header('CF-Region');
            $cfCountry = $request->header('CF-IPCountry');
            if ($cfCity && $cfCountry && $cfCountry !== 'XX') {
                $cfLocation = collect([$cfCity, $cfRegion, strtoupper($cfCountry)])->filter()->implode(', ');
            }
        }

        $meta = Cache::remember('geoip_meta_v2_' . md5($ip), now()->addDays(7), function () use ($ip): array {
            try {
                $res = Http::timeout(2.0)->get("http://ip-api.com/json/{$ip}", [
                    'fields' => 'status,city,regionName,countryCode,isp,org,as,hosting,proxy,mobile',
                ]);

                if ($res->successful() && ($res->json('status') === 'success')) {
                    $parts = array_filter([
                        $res->json('city'),
                        $res->json('regionName'),
                        $res->json('countryCode'),
                    ]);

                    $isp = trim((string) ($res->json('isp') ?: $res->json('org') ?: ''));
                    $org = trim((string) ($res->json('org') ?? ''));
                    $asn = trim((string) ($res->json('as') ?? ''));
                    $hosting = (bool) $res->json('hosting', false);
                    $proxy = (bool) $res->json('proxy', false);

                    $datacenterReason = $this->evaluateDatacenterStatus($hosting, $proxy, $isp, $org, $asn);

                    return [
                        'location' => $parts !== [] ? implode(', ', $parts) : 'Tidak Diketahui',
                        'isp' => $isp !== '' ? substr($isp, 0, 150) : null,
                        'is_datacenter' => $datacenterReason !== null,
                        'reason' => $datacenterReason,
                    ];
                }
            } catch (\Throwable) {
                // Lanjut ke fallback
            }

            try {
                $fallback = Http::timeout(2.0)->get("https://ipwho.is/{$ip}");
                if ($fallback->successful() && ($fallback->json('success') === true)) {
                    $parts = array_filter([
                        $fallback->json('city'),
                        $fallback->json('region'),
                        $fallback->json('country_code'),
                    ]);

                    $isp = trim((string) ($fallback->json('connection.isp') ?: $fallback->json('connection.org') ?: ''));
                    $org = trim((string) ($fallback->json('connection.org') ?? ''));
                    $asn = trim((string) ($fallback->json('connection.asn') ?? ''));

                    $datacenterReason = $this->evaluateDatacenterStatus(false, false, $isp, $org, $asn);

                    return [
                        'location' => $parts !== [] ? implode(', ', $parts) : 'Tidak Diketahui',
                        'isp' => $isp !== '' ? substr($isp, 0, 150) : null,
                        'is_datacenter' => $datacenterReason !== null,
                        'reason' => $datacenterReason,
                    ];
                }
            } catch (\Throwable) {
                // Abaikan bila server offline / timeout
            }

            return [
                'location' => 'Tidak Diketahui',
                'isp' => null,
                'is_datacenter' => false,
                'reason' => null,
            ];
        });

        if ($cfLocation !== null && ($meta['location'] === 'Tidak Diketahui' || $meta['location'] === '')) {
            $meta['location'] = $cfLocation;
        }

        return $meta;
    }

    public function detectBrowser(string $ua): string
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

    public function detectDevice(string $ua): string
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

    private function evaluateDatacenterStatus(bool $hosting, bool $proxy, string $isp, string $org, string $asn): ?string
    {
        if ($hosting) {
            return 'IP Datacenter/Hosting' . ($isp !== '' ? " ({$isp})" : '');
        }

        if ($proxy) {
            return 'IP Proxy/VPN' . ($isp !== '' ? " ({$isp})" : '');
        }

        $haystack = strtolower(trim("{$isp} {$org} {$asn}"));
        if ($haystack !== '') {
            foreach (self::DATACENTER_KEYWORDS as $keyword) {
                if (str_contains($haystack, $keyword)) {
                    return 'Jaringan Datacenter/VPN (' . ($isp !== '' ? $isp : $keyword) . ')';
                }
            }
        }

        return null;
    }
}
