<?php

declare(strict_types=1);

namespace App\Actions\Subscriptions;

use App\Models\Plan;
use Laravel\Cashier\Subscription;

class ResolveSubscriptionPlanAction
{
    public function handle(Subscription $subscription): ?Plan
    {
        $stripeProduct = $subscription->items()->value('stripe_product');

        return is_string($stripeProduct)
            ? Plan::query()->where('stripe_product_id', $stripeProduct)->first()
            : null;
    }
}
