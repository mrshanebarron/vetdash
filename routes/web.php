<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/campaigns', [DashboardController::class, 'campaigns'])->name('campaigns');
Route::get('/clients', [DashboardController::class, 'clients'])->name('clients');
Route::get('/customer-flow', [DashboardController::class, 'customerFlow'])->name('customer-flow');
Route::get('/settings', [DashboardController::class, 'settings'])->name('settings');
