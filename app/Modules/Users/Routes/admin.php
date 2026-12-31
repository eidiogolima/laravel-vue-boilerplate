<?php

declare(strict_types=1);

use App\Modules\Users\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/admin/users')->name('dashboard');

Route::resource('users', UserController::class)->except('show');
