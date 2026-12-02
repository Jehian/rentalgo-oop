<?php

use App\Http\Controllers\Api\RentalApiController;
use App\Http\Controllers\Api\VehicleApiController;
use Illuminate\Support\Facades\Route;

// REST API read-only. Prefix `/api` dan middleware `api` (stateless) dipasang oleh bootstrap/app.php.
Route::middleware('throttle:60,1')->name('api.')->group(function (): void {
    Route::get('/vehicles', [VehicleApiController::class, 'index'])->name('vehicles.index');
    Route::get('/vehicles/{vehicle}', [VehicleApiController::class, 'show'])->name('vehicles.show');

    // Data rental memuat data pelanggan, jadi hanya untuk Admin/Staff (HTTP Basic: email + password).
    Route::middleware('auth.basic:web')->group(function (): void {
        Route::get('/rentals', [RentalApiController::class, 'index'])->name('rentals.index');
        Route::get('/rentals/{rental}', [RentalApiController::class, 'show'])->name('rentals.show');
    });
});
