<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\EmailTemplateController;
use App\Http\Controllers\Admin\ErrorLogController;
use App\Http\Controllers\Admin\IntegrationController;
use App\Http\Controllers\Admin\PlanController;
use App\Http\Controllers\Admin\SubscriptionController;
use App\Http\Controllers\Admin\UserController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified', 'can:viewAny,'.User::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::redirect('/', '/admin/users')->name('dashboard');

        Route::resource('users', UserController::class)->except('show');

        Route::get('integrations', [IntegrationController::class, 'index'])->name('integrations.index');

        Route::resource('plans', PlanController::class)->except('show');
        Route::patch('plans/{plan}/default', [PlanController::class, 'setDefault'])->name('plans.default');

        Route::controller(SubscriptionController::class)
            ->prefix('subscriptions')
            ->name('subscriptions.')
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::patch('{subscription}/cancel', 'cancel')->name('cancel');
                Route::patch('{subscription}/resume', 'resume')->name('resume');
                Route::put('{subscription}/plan', 'update')->name('plan.update');
            });

        Route::controller(EmailTemplateController::class)
            ->prefix('email-templates')
            ->name('email-templates.')
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('{template}', 'show')->name('show');
                Route::get('{template}/preview', 'preview')->name('preview');
                Route::post('{template}/test', 'sendTest')->name('test');
            });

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
    });
