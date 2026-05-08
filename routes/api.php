<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\StorageCellController;
use App\Http\Controllers\TariffController;
use App\Http\Controllers\WheelSetController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/tariffs', [TariffController::class, 'index']);
Route::get('/storage-cells', [StorageCellController::class, 'index']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profile', [AuthController::class, 'profile']);

    Route::apiResource('cars', CarController::class);
    Route::apiResource('wheel-sets', WheelSetController::class)
        ->parameters(['wheel-sets' => 'wheelSet']);
    Route::apiResource('bookings', BookingController::class)->only(['index', 'store', 'show', 'destroy']);

    Route::prefix('admin')->middleware('admin')->group(function () {
        Route::get('/users', [AdminController::class, 'users']);
        Route::get('/bookings', [AdminController::class, 'bookings']);
        Route::put('/bookings/{booking}/status', [AdminController::class, 'updateBookingStatus']);
        Route::get('/storage-load', [AdminController::class, 'storageLoad']);

        Route::get('/storage-cells', [StorageCellController::class, 'adminIndex']);
        Route::post('/storage-cells', [StorageCellController::class, 'store']);
        Route::put('/storage-cells/{storageCell}', [StorageCellController::class, 'update']);

        Route::get('/tariffs', [TariffController::class, 'adminIndex']);
        Route::post('/tariffs', [TariffController::class, 'store']);
        Route::put('/tariffs/{tariff}', [TariffController::class, 'update']);
    });
});
