<?php

declare(strict_types=1);

namespace App\Modules\Billing\Actions;

use App\Modules\Billing\Actions\Plans\ResolveDefaultPlanAction;
use App\Modules\Billing\Actions\Subscriptions\ResolveSubscriptionPlanAction;
use App\Modules\Billing\Models\Plan;
use App\Modules\Teams\Models\Team;

class ResolveTeamPlanAction
{
    public function __construct(
        private readonly ResolveSubscriptionPlanAction $resolveSubscriptionPlan,
        private readonly ResolveDefaultPlanAction $resolveDefaultPlan,
    ) {}

    public function handle(Team $team): Plan
    {
        $subscription = $team->subscription((string) config('billing.subscription_type'));

        if ($subscription === null || ! $subscription->valid()) {
            return $this->resolveDefaultPlan->handle();
        }

        return $this->resolveSubscriptionPlan->handle($subscription) ?? $this->resolveDefaultPlan->handle();
    }
}
