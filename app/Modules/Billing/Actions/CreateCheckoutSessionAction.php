<?php

declare(strict_types=1);

namespace App\Modules\Billing\Actions;

use App\Modules\Billing\Models\Plan;
use App\Modules\Billing\Services\StripeBillingService;
use App\Modules\Teams\Models\Team;

class CreateCheckoutSessionAction
{
    public function __construct(private readonly StripeBillingService $billing) {}

    public function handle(Team $team, Plan $plan): string
    {
        $billingUrl = route('teams.billing.show', $team);

        return $this->billing->checkoutUrl($team, $plan, $billingUrl, $billingUrl);
    }
}
