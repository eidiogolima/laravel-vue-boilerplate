<?php

declare(strict_types=1);

use App\Modules\Integrations\Http\Controllers\Admin\IntegrationController;
use Illuminate\Support\Facades\Route;

Route::get('integrations', [IntegrationController::class, 'index'])->name('integrations.index');
