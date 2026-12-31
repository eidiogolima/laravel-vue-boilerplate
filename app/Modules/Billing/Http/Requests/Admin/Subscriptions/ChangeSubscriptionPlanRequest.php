<?php

declare(strict_types=1);

namespace App\Modules\Billing\Http\Requests\Admin\Subscriptions;

use App\Modules\Billing\Actions\Subscriptions\ResolveSubscriptionPlanAction;
use App\Modules\Billing\Models\Plan;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Exists;
use Laravel\Cashier\Subscription;

class ChangeSubscriptionPlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage', $this->subscription()) ?? false;
    }

    /**
     * @return array<string, array<int, Closure|Exists|string>>
     */
    public function rules(): array
    {
        return [
            'plan_id' => [
                'required',
                'integer',
                Rule::exists('plans', 'id')->where('is_active', true)->whereNotNull('stripe_price_id'),
                $this->ensurePlanDiffersFromCurrentOne(),
            ],
        ];
    }

    public function plan(): Plan
    {
        return Plan::query()->findOrFail($this->integer('plan_id'));
    }

    public function subscription(): Subscription
    {
        /** @var Subscription */
        return $this->route('subscription');
    }

    /**
     * @return Closure(string, mixed, Closure(string): void): void
     */
    private function ensurePlanDiffersFromCurrentOne(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail): void {
            $currentPlan = app(ResolveSubscriptionPlanAction::class)->handle($this->subscription());

            if ($currentPlan?->id === (int) $value) {
                $fail(__('errors.billing.plan_not_available'));
            }
        };
    }
}
