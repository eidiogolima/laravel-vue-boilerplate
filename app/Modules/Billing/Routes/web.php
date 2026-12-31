<?php

declare(strict_types=1);

use App\Modules\Billing\Http\Controllers\BillingController;
use App\Modules\Billing\Http\Controllers\BillingPortalController;
use App\Modules\Billing\Http\Controllers\CheckoutController;
use App\Modules\Billing\Http\Controllers\SubscriptionController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::prefix('teams')
        ->name('teams.')
        ->scopeBindings()
        ->group(function () {
            Route::prefix('{team}/billing')
                ->name('billing.')
                ->group(function () {
                    Route::get('/', [BillingController::class, 'show'])->name('show');
                    Route::post('checkout', [CheckoutController::class, 'store'])->name('checkout');
                    Route::post('portal', [BillingPortalController::class, 'store'])->name('portal');
                    Route::put('plan', [SubscriptionController::class, 'update'])->name('plan.update');
                    Route::delete('subscription', [SubscriptionController::class, 'destroy'])->name('subscription.destroy');
                    Route::post('subscription/resume', [SubscriptionController::class, 'resume'])->name('subscription.resume');
                });
        });
});
