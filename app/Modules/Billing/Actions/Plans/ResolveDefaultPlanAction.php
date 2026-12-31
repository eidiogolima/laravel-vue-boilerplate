<?php

declare(strict_types=1);

namespace App\Modules\Billing\Actions\Plans;

use App\Modules\Billing\Models\Plan;

class ResolveDefaultPlanAction
{
    public function handle(): Plan
    {
        return Plan::query()->where('is_default', true)->firstOrFail();
    }
}
