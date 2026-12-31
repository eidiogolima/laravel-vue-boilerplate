<?php

declare(strict_types=1);

namespace App\Modules\Billing\Actions;

use App\Modules\Billing\Notifications\PaymentFailedNotification;
use App\Modules\Teams\Models\Team;

class NotifyTeamOfFailedPaymentAction
{
    public function handle(Team $team): void
    {
        $team->owner->notify(new PaymentFailedNotification($team));
    }
}
