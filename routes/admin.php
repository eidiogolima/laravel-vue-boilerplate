<?php

declare(strict_types=1);

use App\Modules\Users\Models\User;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified', 'can:viewAny,'.User::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        foreach (['Users', 'Integrations', 'Billing', 'EmailTemplates', 'ErrorLogs'] as $module) {
            require app_path("Modules/{$module}/Routes/admin.php");
        }
    });
