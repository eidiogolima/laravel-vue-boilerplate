<?php

declare(strict_types=1);

use App\Modules\ErrorLogs\Http\Controllers\Admin\ErrorLogController;
use Illuminate\Support\Facades\Route;

Route::controller(ErrorLogController::class)
    ->prefix('error-logs')
    ->name('error-logs.')
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('test-error', 'triggerTestError')->name('test-error');
        Route::get('{errorLog}', 'show')->name('show');
        Route::patch('{errorLog}/resolution', 'updateResolution')->name('resolution');
        Route::delete('{errorLog}', 'destroy')->name('destroy');
    });
