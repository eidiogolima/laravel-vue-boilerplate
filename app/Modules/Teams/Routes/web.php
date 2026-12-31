<?php

declare(strict_types=1);

use App\Modules\Teams\Http\Controllers\CurrentTeamController;
use App\Modules\Teams\Http\Controllers\TeamController;
use App\Modules\Teams\Http\Controllers\TeamInvitationController;
use App\Modules\Teams\Http\Controllers\TeamMemberController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('team-invitations/{invitation:token}', [TeamInvitationController::class, 'accept'])
        ->name('team-invitations.accept');

    Route::prefix('teams')
        ->name('teams.')
        ->scopeBindings()
        ->group(function () {
            Route::get('/', [TeamController::class, 'index'])->name('index');
            Route::post('/', [TeamController::class, 'store'])->name('store');
            Route::get('{team}', [TeamController::class, 'show'])->name('show');
            Route::put('{team}', [TeamController::class, 'update'])->name('update');
            Route::delete('{team}', [TeamController::class, 'destroy'])->name('destroy');

            Route::put('{team}/current', [CurrentTeamController::class, 'update'])->name('current.update');

            Route::patch('{team}/members/{user}', [TeamMemberController::class, 'update'])->name('members.update');
            Route::delete('{team}/members/{user}', [TeamMemberController::class, 'destroy'])->name('members.destroy');

            Route::post('{team}/invitations', [TeamInvitationController::class, 'store'])->name('invitations.store');
            Route::delete('{team}/invitations/{invitation}', [TeamInvitationController::class, 'destroy'])->name('invitations.destroy');
        });
});
