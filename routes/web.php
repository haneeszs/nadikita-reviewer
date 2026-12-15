<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ReviewerPortalController;
use Illuminate\Support\Facades\Route;

// Guest Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Reviewer Portal Routes
Route::middleware('auth')->group(function () {
    // Page 0: Simple Overview Dashboard (Default Landing Page After Login)
    Route::get('/', [ReviewerPortalController::class, 'overview'])->name('reviewer.overview');

    // Page 1: Risk & Alert Monitor
    Route::get('/alerts', [ReviewerPortalController::class, 'index'])->name('reviewer.dashboard');
    Route::post('/alerts', [ReviewerPortalController::class, 'storeAlert'])->name('reviewer.alerts.store');
    Route::patch('/alerts/{alert}/close', [ReviewerPortalController::class, 'closeAlert'])->name('reviewer.alerts.close');

    // Page 2: Rule Configurations
    Route::get('/rules', [ReviewerPortalController::class, 'rules'])->name('reviewer.rules');
    Route::post('/rules', [ReviewerPortalController::class, 'storeRule'])->name('reviewer.rules.store');
    Route::patch('/rules/{rule}', [ReviewerPortalController::class, 'updateRule'])->name('reviewer.rules.update');

    // Page 3: Immutable Audit Log
    Route::get('/audit-logs', [ReviewerPortalController::class, 'auditLogs'])->name('reviewer.audit');
});