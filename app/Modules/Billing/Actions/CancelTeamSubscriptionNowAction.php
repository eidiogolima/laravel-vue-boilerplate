<?php

declare(strict_types=1);

namespace App\Modules\Billing\Actions;

use App\Modules\Billing\Services\StripeBillingService;
use App\Modules\Teams\Models\Team;

class CancelTeamSubscriptionNowAction
{
    public function __construct(private readonly StripeBillingService $billing) {}

    public function handle(Team $team): void
    {
        $this->billing->cancelNow($team);
    }
}
