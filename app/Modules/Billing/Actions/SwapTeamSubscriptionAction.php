<?php

declare(strict_types=1);

namespace App\Modules\Billing\Actions;

use App\Modules\Billing\Models\Plan;
use App\Modules\Billing\Services\StripeBillingService;
use App\Modules\Teams\Models\Team;

class SwapTeamSubscriptionAction
{
    public function __construct(private readonly StripeBillingService $billing) {}

    public function handle(Team $team, Plan $plan): void
    {
        $this->billing->swap($team, $plan);
    }
}
