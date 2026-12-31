<?php

declare(strict_types=1);

use App\Modules\Locale\Http\Controllers\LocaleController;
use Illuminate\Support\Facades\Route;

Route::post('locale', [LocaleController::class, 'update'])->name('locale.update');
