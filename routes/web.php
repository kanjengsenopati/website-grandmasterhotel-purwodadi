<?php

use App\Http\Controllers\HotelController;
use App\Http\Controllers\VisitTrackingController;
use App\Http\Middleware\TrackWebVisit;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

Route::middleware([TrackWebVisit::class])->group(function () {
    Route::get('/', [HotelController::class, 'home'])->name('hotel.home');
    Route::get('/kamar/{slug}', [HotelController::class, 'roomDetail'])->name('hotel.room.detail');
    Route::get('/tour-360/{slug?}', [HotelController::class, 'virtualTour'])->name('hotel.virtual-tour');
});

Route::post('/inquiry', [HotelController::class, 'storeInquiry'])->name('hotel.inquiry.store');

Route::post('/_track/visit', [VisitTrackingController::class, 'store'])
    ->middleware('throttle:30,1')
    ->name('hotel.track-visit');

Route::get('/robots.txt', function () {
    $allowIndexing = Schema::hasTable('site_settings')
        && SiteSetting::getValue('allow_search_indexing', '0') === '1';

    $content = $allowIndexing
        ? "User-agent: *\nDisallow: /admin\n"
        : "User-agent: *\nDisallow: /\n";

    return response($content, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
})->name('robots.txt');
