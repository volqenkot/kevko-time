<?php

use App\Enums\UserRole;
use App\Http\Controllers\PortalController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (! auth()->check()) {
        return redirect()->route('login');
    }

    return auth()->user()->role === UserRole::Admin
        ? redirect('/admin')
        : redirect()->route('portal.dashboard');
});

Route::get('/terminal', function () {
    if (auth()->check() && auth()->user()->role === UserRole::Employee) {
        return redirect()->route('portal.dashboard');
    }

    return redirect()->route('login');
})->name('terminal.redirect');

Route::middleware(['auth', 'employee'])->prefix('portal')->name('portal.')->group(function () {
    Route::get('/two-factor-setup', [PortalController::class, 'twoFactorSetup'])->name('two-factor-setup');

    Route::middleware(['ensure.two.factor'])->group(function () {
        Route::get('/', [PortalController::class, 'dashboard'])->name('dashboard');
        Route::get('/profil', [PortalController::class, 'profile'])->name('profile');

        Route::post('/clock-in', [PortalController::class, 'clockIn'])->name('clock-in');
        Route::post('/clock-out', [PortalController::class, 'clockOut'])->name('clock-out');
        Route::post('/pause-start', [PortalController::class, 'pauseStart'])->name('pause-start');
        Route::post('/pause-end', [PortalController::class, 'pauseEnd'])->name('pause-end');
        Route::post('/leave-request', [PortalController::class, 'storeLeaveRequest'])->name('leave-request');
    });
});
