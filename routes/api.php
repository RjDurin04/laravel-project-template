<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->group(function (): void {
    Route::get('health', fn (Request $request): array => [
        'status' => 'ok',
        'app' => config('app.name'),
        'environment' => app()->environment(),
    ])->name('health');
});
