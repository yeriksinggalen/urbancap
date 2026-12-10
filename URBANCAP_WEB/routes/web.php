<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JackController;
use App\Http\Controllers\PolicyDashboardController;
use App\Http\Controllers\PortalController;
use Illuminate\Support\Facades\Route;

// Public Smart Tourism Portal (Kota Tua & Jakarta)
Route::get('/', [PortalController::class, 'index'])->name('portal.index');
Route::get('/jack/alerts', [JackController::class, 'alerts'])->name('jack.alerts');
Route::post('/jack/chat', [JackController::class, 'chat'])->name('jack.chat');

// Authentication
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// RBAC Internal Dashboard
Route::middleware(['auth', 'role:super_admin,operator_cctv,contributor_mitra'])
    ->prefix('dashboard')
    ->name('dashboard.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('index');

        Route::post('/cctv/{camera}/status', [DashboardController::class, 'updateCctvStatus'])
            ->middleware('role:super_admin,operator_cctv')
            ->name('cctv.status');

        Route::post('/cctv/{camera}/analyze-ai', [DashboardController::class, 'analyzeCctvWithGemini'])
            ->middleware('role:super_admin,operator_cctv')
            ->name('cctv.analyze');

        Route::patch('/destinations/{destination}/accessibility', [DashboardController::class, 'updateAccessibility'])
            ->middleware('role:super_admin,contributor_mitra')
            ->name('destinations.accessibility');

        Route::post('/accommodations/{accommodation}/ota-links', [DashboardController::class, 'storeOtaLink'])
            ->middleware('role:super_admin,contributor_mitra')
            ->name('accommodations.ota');

        Route::patch('/users/{user}/role', [DashboardController::class, 'updateUserRole'])
            ->middleware('role:super_admin')
            ->name('users.role');
    });

// Policy Maker Executive Dashboard (All Jakarta CCTV, Security/Traffic Alerts, Jakarta Satu & SDGs Decision Support)
Route::middleware(['auth', 'role:super_admin,pemangku_kebijakan'])
    ->prefix('executive-dashboard')
    ->name('executive.')
    ->group(function () {
        Route::get('/', [PolicyDashboardController::class, 'index'])->name('dashboard');
        Route::get('/alerts', [PolicyDashboardController::class, 'alertsJson'])->name('alerts');
        Route::post('/decision-advisor', [PolicyDashboardController::class, 'askPolicyAdvisor'])->name('advisor');
    });
