<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;
use App\Models\RoomType;

// Halaman utama - kirim data room_types
Route::get('/', function () {
    $room_types = RoomType::all();
    return view('welcome', compact('room_types'));
});

// Route booking
Route::get('/booking', [BookingController::class, 'create']);
Route::post('/booking', [BookingController::class, 'store']);
Route::get('/booking-list', [BookingController::class, 'index']);
