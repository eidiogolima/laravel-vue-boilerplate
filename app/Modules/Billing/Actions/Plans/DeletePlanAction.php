<?php

declare(strict_types=1);

namespace App\Modules\Billing\Actions\Plans;

use App\Modules\Billing\Models\Plan;
use App\Modules\Billing\Services\StripeBillingService;

class DeletePlanAction
{
    public function __construct(private readonly StripeBillingService $billing) {}

    public function handle(Plan $plan): void
    {
        if ($plan->stripe_product_id !== null) {
            $this->billing->archiveProduct($plan);
        }

        $plan->delete();
    }
}
