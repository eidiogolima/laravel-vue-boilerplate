<?php

declare(strict_types=1);

namespace App\Actions\Billing;

use App\Models\Team;
use App\Services\Billing\StripeBillingService;

class CancelTeamSubscriptionNowAction
{
    public function __construct(private readonly StripeBillingService $billing) {}

    public function handle(Team $team): void
    {
        $this->billing->cancelNow($team);
    }
}
