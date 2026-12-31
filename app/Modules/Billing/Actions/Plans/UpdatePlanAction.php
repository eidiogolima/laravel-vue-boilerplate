<?php

declare(strict_types=1);

namespace App\Modules\Billing\Actions\Plans;

use App\Modules\Billing\Models\Plan;
use App\Modules\Billing\Services\StripeBillingService;

class UpdatePlanAction
{
    public function __construct(private readonly StripeBillingService $billing) {}

    public function handle(Plan $plan, string $name, ?string $description, int $monthlyAmount, ?int $memberLimit, bool $isActive): Plan
    {
        $previousAmount = $plan->monthly_amount;

        $plan->fill([
            'name' => $name,
            'description' => $description,
            'member_limit' => $memberLimit,
            'is_active' => $isActive,
        ]);

        if ($plan->stripe_product_id !== null) {
            $this->billing->updateProduct($plan);

            if ($monthlyAmount !== $previousAmount) {
                $plan->stripe_price_id = $this->billing->replacePrice($plan, $monthlyAmount);
                $plan->monthly_amount = $monthlyAmount;
            }
        }

        $plan->save();

        return $plan;
    }
}
