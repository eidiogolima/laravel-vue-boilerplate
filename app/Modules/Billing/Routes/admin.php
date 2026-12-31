<?php

declare(strict_types=1);

use App\Modules\Billing\Http\Controllers\Admin\PlanController;
use App\Modules\Billing\Http\Controllers\Admin\SubscriptionController;
use Illuminate\Support\Facades\Route;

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
