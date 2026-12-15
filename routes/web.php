<?php

use App\Http\Controllers\HotelController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HotelController::class, 'home'])->name('hotel.home');
Route::get('/kamar/{slug}', [HotelController::class, 'roomDetail'])->name('hotel.room.detail');
Route::get('/tour-360/{slug?}', [HotelController::class, 'virtualTour'])->name('hotel.virtual-tour');
Route::post('/inquiry', [HotelController::class, 'storeInquiry'])->name('hotel.inquiry.store');
