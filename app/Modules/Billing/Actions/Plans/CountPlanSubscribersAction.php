<?php

declare(strict_types=1);

namespace App\Modules\Billing\Actions\Plans;

use App\Modules\Billing\Models\Plan;
use Laravel\Cashier\SubscriptionItem;

class CountPlanSubscribersAction
{
    public function handle(Plan $plan): int
    {
        if ($plan->stripe_product_id === null) {
            return 0;
        }

        return SubscriptionItem::query()->where('stripe_product', $plan->stripe_product_id)->count();
    }
}
