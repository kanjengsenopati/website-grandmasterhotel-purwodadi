<?php

namespace App\Http\Middleware;

use App\Models\SiteSetting;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class TrackWebVisit
{
    /**
     * Pencatatan kunjungan kini dilakukan melalui JS Beacon (POST /_track/visit)
     * untuk menyaring bot/scanner HTTP polos. Middleware ini menjaga proteksi
     * pre-launch via HTTP header X-Robots-Tag secara dinamis.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        try {
            $allowIndexing = Schema::hasTable('site_settings')
                && SiteSetting::getValue('allow_search_indexing', '0') === '1';

            if (! $allowIndexing) {
                $response->headers->set('X-Robots-Tag', 'noindex, nofollow, noarchive');
            }
        } catch (\Throwable) {
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow, noarchive');
        }

        return $response;
    }
}
