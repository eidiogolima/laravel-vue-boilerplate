<?php

declare(strict_types=1);

namespace App\Http\Requests\Billing;

use App\Actions\Billing\ResolveTeamPlanAction;
use App\Concerns\TeamPlanValidationRules;
use App\Models\Team;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Exists;

class ChangePlanRequest extends FormRequest
{
    use TeamPlanValidationRules;

    public function authorize(): bool
    {
        return $this->user()?->can('manageBilling', $this->team()) ?? false;
    }

    /**
     * @return array<string, array<int, Closure|Exists|string>>
     */
    public function rules(): array
    {
        return [
            'plan_id' => $this->planIdRules($this->ensureTeamIsSubscribedToAnotherPlan()),
        ];
    }

    public function team(): Team
    {
        /** @var Team */
        return $this->route('team');
    }

    /**
     * @return Closure(string, mixed, Closure(string): void): void
     */
    private function ensureTeamIsSubscribedToAnotherPlan(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail): void {
            $team = $this->team();
            $isSubscribed = $team->subscribed((string) config('billing.subscription_type'));

            if (! $isSubscribed || app(ResolveTeamPlanAction::class)->handle($team)->id === (int) $value) {
                $fail(__('errors.billing.plan_not_available'));
            }
        };
    }
}
