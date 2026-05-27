<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Client\DashboardController as ClientDashboardController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Staff\DashboardController as StaffDashboardController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified', 'active'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    Route::get('admin/dashboard', AdminDashboardController::class)
        ->middleware('role:admin')
        ->name('admin.dashboard');

    Route::get('staff/dashboard', StaffDashboardController::class)
        ->middleware('role:staff|admin')
        ->name('staff.dashboard');

    Route::get('client/dashboard', ClientDashboardController::class)
        ->middleware('role:client|staff|admin')
        ->name('client.dashboard');
});

require __DIR__.'/settings.php';
