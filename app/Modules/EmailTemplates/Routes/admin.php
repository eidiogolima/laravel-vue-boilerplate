<?php

declare(strict_types=1);

use App\Modules\EmailTemplates\Http\Controllers\Admin\EmailTemplateController;
use Illuminate\Support\Facades\Route;

Route::controller(EmailTemplateController::class)
    ->prefix('email-templates')
    ->name('email-templates.')
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('{template}', 'show')->name('show');
        Route::get('{template}/preview', 'preview')->name('preview');
        Route::post('{template}/test', 'sendTest')->name('test');
    });
