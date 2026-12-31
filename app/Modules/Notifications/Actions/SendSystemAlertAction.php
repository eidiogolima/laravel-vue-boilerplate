<?php

declare(strict_types=1);

namespace App\Modules\Notifications\Actions;

use App\Modules\Notifications\Notifications\SystemAlertNotification;
use App\Modules\Users\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Notification;

class SendSystemAlertAction
{
    /**
     * @param  User|Collection<int, User>  $recipients
     */
    public function handle(User|Collection $recipients, SystemAlertNotification $alert): void
    {
        Notification::send($recipients, $alert);
    }
}
