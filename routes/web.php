<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
    Route::inertia('components', 'Components')->name('components');
});

foreach (['Locale', 'Notifications', 'Users', 'Teams', 'Billing', 'Auth'] as $module) {
    require app_path("Modules/{$module}/Routes/web.php");
}

require __DIR__.'/admin.php';
