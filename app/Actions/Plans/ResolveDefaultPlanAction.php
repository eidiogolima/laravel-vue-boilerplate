<?php

declare(strict_types=1);

namespace App\Actions\Plans;

use App\Models\Plan;

class ResolveDefaultPlanAction
{
    public function handle(): Plan
    {
        return Plan::query()->where('is_default', true)->firstOrFail();
    }
}
