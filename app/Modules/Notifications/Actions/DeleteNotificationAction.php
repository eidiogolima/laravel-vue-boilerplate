<?php

declare(strict_types=1);

namespace App\Modules\Notifications\Actions;

use Illuminate\Notifications\DatabaseNotification;

class DeleteNotificationAction
{
    public function handle(DatabaseNotification $notification): void
    {
        $notification->delete();
    }
}
