<?php

declare(strict_types=1);

namespace App\Actions\Billing;

use App\Enums\BillingPlan;
use App\Models\Team;
use App\Services\Billing\StripeBillingService;

class CreateCheckoutSessionAction
{
    public function __construct(private readonly StripeBillingService $billing) {}

    public function handle(Team $team, BillingPlan $plan): string
    {
        $billingUrl = route('teams.billing.show', $team);

        return $this->billing->checkoutUrl($team, $plan, $billingUrl, $billingUrl);
    }
}
