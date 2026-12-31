<?php

declare(strict_types=1);

namespace App\Modules\Billing\Actions\Plans;

use App\Modules\Billing\Models\Plan;
use Illuminate\Support\Facades\DB;

class SetDefaultPlanAction
{
    public function handle(Plan $plan): Plan
    {
        DB::transaction(function () use ($plan): void {
            Plan::query()->whereKeyNot($plan->id)->update(['is_default' => false]);

            $plan->forceFill(['is_default' => true, 'is_active' => true])->save();
        });

        return $plan;
    }
}
