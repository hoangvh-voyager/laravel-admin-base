<?php

use Illuminate\Support\Facades\Route;
use Modules\Catalog\Http\Controllers\ServiceController;

Route::middleware(['auth', 'verified'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('services', ServiceController::class)->except('show');
    });
