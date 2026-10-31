<?php

declare(strict_types=1);

namespace App\Actions\Billing;

use App\Models\Team;
use App\Notifications\PaymentFailedNotification;

class NotifyTeamOfFailedPaymentAction
{
    public function handle(Team $team): void
    {
        $team->owner->notify(new PaymentFailedNotification($team));
    }
}
