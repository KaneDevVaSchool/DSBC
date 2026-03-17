<?php

use App\Http\Controllers\Api\CandidatesDataController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', fn () => view('auth.login'))->name('login');
    Route::get('/auth/google/redirect', [GoogleAuthController::class, 'redirect'])->name('auth.google.redirect');
});

Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])
    ->name('auth.google.callback')
    ->middleware('throttle:10,1');

Route::post('/logout', function () {
    auth()->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect()->route('login');
})->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/', fn () => redirect(config('google_auth.redirect_after_login', '/dashboard')));
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/hdnd-tinh', [DashboardController::class, 'hdndTinh'])->name('dashboard.hdnd-tinh');
    Route::get('/dashboard/quoc-hoi', [DashboardController::class, 'quocHoi'])->name('dashboard.quoc-hoi');
    Route::get('/dashboard/xa', [DashboardController::class, 'xa'])->name('dashboard.xa');

    Route::get('/dashboard/{type}/data', [CandidatesDataController::class, 'data'])
        ->where('type', 'hdnd-tinh|quoc-hoi|xa')
        ->middleware('throttle:60,1')
        ->name('dashboard.data');
    Route::get('/dashboard/{type}/detail/{id}', [CandidatesDataController::class, 'detail'])
        ->where('type', 'hdnd-tinh|quoc-hoi|xa')
        ->middleware('throttle:120,1')
        ->name('dashboard.detail');
    Route::get('/dashboard/{type}/filters', [CandidatesDataController::class, 'filters'])
        ->where('type', 'hdnd-tinh|quoc-hoi|xa')
        ->middleware('throttle:30,1')
        ->name('dashboard.filters');
});
