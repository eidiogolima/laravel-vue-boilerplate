<?php

declare(strict_types=1);

namespace App\Modules\Billing\Actions\Plans;

use App\Modules\Billing\Models\Plan;
use App\Modules\Billing\Services\StripeBillingService;

class CreatePlanAction
{
    public function __construct(private readonly StripeBillingService $billing) {}

    public function handle(string $name, ?string $description, int $monthlyAmount, ?int $memberLimit, bool $isActive): Plan
    {
        $plan = new Plan([
            'name' => $name,
            'description' => $description,
            'monthly_amount' => $monthlyAmount,
            'member_limit' => $memberLimit,
            'is_active' => $isActive,
            'is_default' => false,
        ]);

        if ($plan->isPaid()) {
            $stripeIds = $this->billing->createProductWithPrice($plan);

            $plan->stripe_product_id = $stripeIds['product_id'];
            $plan->stripe_price_id = $stripeIds['price_id'];
        }

        $plan->save();

        return $plan;
    }
}
