<?php

declare(strict_types=1);

namespace App\Actions\Billing;

use App\Enums\BillingPlan;
use App\Models\Team;
use App\Services\Billing\StripeBillingService;

class SwapTeamSubscriptionAction
{
    public function __construct(private readonly StripeBillingService $billing) {}

    public function handle(Team $team, BillingPlan $plan): void
    {
        $this->billing->swap($team, $plan);
    }
}
