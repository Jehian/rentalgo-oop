<?php

use App\Http\Controllers\BookingNotificationController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\RentalController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:web')->group(function (): void {
    Route::get('/notifications/bookings', BookingNotificationController::class)
        ->name('notifications.bookings');

    Route::resource('rentals', RentalController::class)->except(['destroy']);
    Route::get('/rentals/{rental}/invoice', [RentalController::class, 'invoice'])
        ->name('rentals.invoice');
    Route::post('/rentals/{rental}/return', [RentalController::class, 'returnVehicle'])
        ->name('rentals.return');
    Route::post('/rentals/{rental}/cancel', [RentalController::class, 'cancel'])
        ->name('rentals.cancel');

    Route::resource('payments', PaymentController::class);
    Route::post('/payments/{payment}/mark-paid', [PaymentController::class, 'markPaid'])
        ->name('payments.mark-paid');
    Route::post('/payments/{payment}/mark-failed', [PaymentController::class, 'markFailed'])
        ->name('payments.mark-failed');
});
