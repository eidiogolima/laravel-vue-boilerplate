<?php

declare(strict_types=1);

namespace App\Modules\Notifications\Actions;

use App\Modules\Users\Models\User;

class CountUnreadNotificationsAction
{
    public function handle(User $user): int
    {
        return $user->unreadNotifications()->count();
    }
}
