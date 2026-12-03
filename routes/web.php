
<?php

use App\Http\Controllers\ReviewerPortalController;
use Illuminate\Support\Facades\Route;

// Page 1: Risk & Alert Monitor
Route::get('/', [ReviewerPortalController::class, 'index'])->name('reviewer.dashboard');
Route::post('/alerts', [ReviewerPortalController::class, 'storeAlert'])->name('reviewer.alerts.store');
Route::patch('/alerts/{alert}/close', [ReviewerPortalController::class, 'closeAlert'])->name('reviewer.alerts.close');

// Page 2: Rule Configurations
Route::get('/rules', [ReviewerPortalController::class, 'rules'])->name('reviewer.rules');
Route::post('/rules', [ReviewerPortalController::class, 'storeRule'])->name('reviewer.rules.store');
Route::patch('/rules/{rule}', [ReviewerPortalController::class, 'updateRule'])->name('reviewer.rules.update');

// Page 3: Immutable Audit Log
Route::get('/audit-logs', [ReviewerPortalController::class, 'auditLogs'])->name('reviewer.audit');

