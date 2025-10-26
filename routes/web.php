<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ClaimController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PolicyController;
use App\Http\Controllers\Admin\ClaimController as AdminClaimController;
use App\Http\Middleware\AdminBasicAuth;

Route::get('/', [HomeController::class, 'index']);
Route::get('/about', [HomeController::class, 'about']);
Route::get('/pricing', [HomeController::class, 'pricing']);
Route::get('/faq', [HomeController::class, 'faq']);

Route::get('/contact', [ContactController::class, 'show']);
Route::post('/contact', [ContactController::class, 'store']);

Route::get('/claims/create', [ClaimController::class, 'create'])->name('claims.create')->middleware('throttle:10,1');
Route::post('/claims', [ClaimController::class, 'store'])->name('claims.store')->middleware('throttle:10,1');
Route::get('/claims/{claim}', [ClaimController::class, 'show'])->name('claims.show');

Route::get('/policies/{policy}', [PolicyController::class, 'show'])->name('policies.show');

// Admin routes protected by simple HTTP basic auth using ADMIN_USER/ADMIN_PASS
Route::prefix('admin')->middleware(\App\Http\Middleware\AdminBasicAuth::class)->group(function () {
    Route::get('/claims', [AdminClaimController::class, 'index']);
    Route::get('/claims/{claim}', [AdminClaimController::class, 'show']);
    Route::put('/claims/{claim}', [AdminClaimController::class, 'update']);
});
