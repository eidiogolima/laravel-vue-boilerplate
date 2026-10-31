<?php

declare(strict_types=1);

namespace App\Actions\Billing;

use App\Enums\BillingPlan;
use App\Models\Team;

class ResolveTeamPlanAction
{
    public function handle(Team $team): BillingPlan
    {
        $subscription = $team->subscription((string) config('billing.subscription_type'));

        if ($subscription === null || ! $subscription->valid()) {
            return BillingPlan::Free;
        }

        return BillingPlan::fromPriceId($subscription->stripe_price);
    }
}
