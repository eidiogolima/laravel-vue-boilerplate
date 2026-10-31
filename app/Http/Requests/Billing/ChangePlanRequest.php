<?php

declare(strict_types=1);

namespace App\Http\Requests\Billing;

use App\Actions\Billing\ResolveTeamPlanAction;
use App\Enums\BillingPlan;
use App\Models\Team;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\In;

class ChangePlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manageBilling', $this->team()) ?? false;
    }

    /**
     * @return array<string, array<int, Closure|In|ValidationRule|string>>
     */
    public function rules(): array
    {
        return [
            'plan' => ['required', Rule::in(BillingPlan::paidValues()), $this->ensurePlanCanBeSelected()],
        ];
    }

    public function plan(): BillingPlan
    {
        return $this->enum('plan', BillingPlan::class) ?? BillingPlan::Pro;
    }

    public function team(): Team
    {
        /** @var Team */
        return $this->route('team');
    }

    /**
     * @return Closure(string, mixed, Closure(string): void): void
     */
    private function ensurePlanCanBeSelected(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail): void {
            $team = $this->team();
            $type = (string) config('billing.subscription_type');
            $plan = $this->plan();
            $resolvedPlan = app(ResolveTeamPlanAction::class)->handle($team);

            if (! $team->subscribed($type) || $resolvedPlan === $plan) {
                $fail(__('errors.billing.plan_not_available'));

                return;
            }

            $limit = $plan->memberLimit();

            if ($limit !== null && $team->users()->count() > $limit) {
                $fail(__('errors.billing.too_many_members', ['limit' => $limit]));
            }
        };
    }
}
