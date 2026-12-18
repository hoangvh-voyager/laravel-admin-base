<?php

use Illuminate\Support\Facades\Route;
use Modules\Staff\Http\Controllers\StaffMemberController;

Route::middleware(['auth', 'verified'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('staff', StaffMemberController::class)->except('show');
    });
