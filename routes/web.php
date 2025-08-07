<?php

use App\Http\Controllers\AffiliateController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/health-check', function () {
    return response()->json([
        'status' => 'ok',
        'timestamp' => now()->toISOString(),
    ]);
})->name('health-check');

Route::get('/', function () {
    return Inertia::render('welcome');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('dashboard');
    })->name('dashboard');
});

// Affiliate system routes
Route::controller(AffiliateController::class)->group(function () {
    Route::get('/affiliate', 'index')->name('affiliate.index');
    Route::get('/affiliate/register', 'create')->name('affiliate.create');
    Route::post('/affiliate', 'store')->name('affiliate.store');
    Route::get('/affiliate/{affiliate}', 'show')->name('affiliate.show');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
