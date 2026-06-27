<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\RevenueController;
use App\Http\Controllers\DashboardController;

// Public routes
Route::get('/', function () {
    return view('welcome');
});

// Protected routes
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Shipments resource
    Route::resource('shipments', ShipmentController::class);
    
    // Shipment search
    Route::get('/shipments-search', [ShipmentController::class, 'search'])->name('shipments.search');

    // Tracking routes
    Route::prefix('tracking')->name('tracking.')->group(function () {
        Route::get('/status-requests', [TrackingController::class, 'statusRequests'])->middleware('is.admin')->name('status-requests');
        Route::post('/status-requests/{statusRequest}/approve', [TrackingController::class, 'approveStatusRequest'])->middleware('is.admin')->name('status-requests.approve');
        Route::post('/status-requests/{statusRequest}/reject', [TrackingController::class, 'rejectStatusRequest'])->middleware('is.admin')->name('status-requests.reject');
        Route::post('/{shipment}/update-status', [TrackingController::class, 'updateStatus'])->name('update-status');
        Route::post('/{shipment}/request-status', [TrackingController::class, 'requestStatus'])->name('request-status');
        Route::get('/{shipment}/history', [TrackingController::class, 'history'])->name('history');
    });

    // Revenue routes (admin only)
    Route::prefix('revenue')->name('revenue.')->middleware('is.admin')->group(function () {
        Route::get('/', [RevenueController::class, 'index'])->name('index');

Route::get('/export/{tahun}', [RevenueController::class, 'export'])->name('export');

Route::get('/{tahun}/{bulan}', [RevenueController::class, 'detail'])->name('detail');

Route::post('/{tahun}/{bulan}/update-trip', [RevenueController::class, 'updateTrip'])->name('update-trip');

Route::post('/{tahun}/{bulan}/recalculate', [RevenueController::class, 'recalculate'])->name('recalculate');
    });
});

// Public tracking lookup by nomor resi
Route::get('/tracking/{kodeResi}', [TrackingController::class, 'showPublic'])->name('tracking.show');

require __DIR__.'/auth.php';