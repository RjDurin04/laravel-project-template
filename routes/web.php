<?php

use App\Enums\Permission;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Client\DashboardController as ClientDashboardController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Staff\DashboardController as StaffDashboardController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified', 'active'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    Route::get('admin/dashboard', AdminDashboardController::class)
        ->middleware([
            'starter.permission:'.Permission::AccessAdmin->value,
            'privileged.mfa',
        ])
        ->name('admin.dashboard');

    Route::get('staff/dashboard', StaffDashboardController::class)
        ->middleware('starter.permission:'.Permission::AccessStaff->value)
        ->name('staff.dashboard');

    Route::get('client/dashboard', ClientDashboardController::class)
        ->middleware('starter.permission:'.Permission::AccessClient->value)
        ->name('client.dashboard');
});

require __DIR__.'/settings.php';
