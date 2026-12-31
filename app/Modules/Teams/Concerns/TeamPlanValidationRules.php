<?php

declare(strict_types=1);

namespace App\Modules\Teams\Concerns;

use App\Modules\Billing\Models\Plan;
use App\Modules\Teams\Models\Team;
use Closure;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Exists;

trait TeamPlanValidationRules
{
    abstract public function team(): Team;

    public function plan(): Plan
    {
        return Plan::query()->findOrFail($this->integer('plan_id'));
    }

    /**
     * @return array<int, Closure|Exists|string>
     */
    protected function planIdRules(Closure $planAvailabilityRule): array
    {
        return [
            'required',
            'integer',
            Rule::exists('plans', 'id')->where('is_active', true)->whereNotNull('stripe_price_id'),
            $planAvailabilityRule,
            $this->ensureTeamFitsThePlan(),
        ];
    }

    /**
     * @return Closure(string, mixed, Closure(string): void): void
     */
    private function ensureTeamFitsThePlan(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail): void {
            $limit = Plan::query()->find((int) $value)?->member_limit;

            if ($limit !== null && $this->team()->users()->count() > $limit) {
                $fail(__('errors.billing.too_many_members', ['limit' => $limit]));
            }
        };
    }
}
