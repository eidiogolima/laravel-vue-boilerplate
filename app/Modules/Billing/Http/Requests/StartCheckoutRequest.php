<?php

declare(strict_types=1);

namespace App\Modules\Billing\Http\Requests;

use App\Modules\Teams\Concerns\TeamPlanValidationRules;
use App\Modules\Teams\Models\Team;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Exists;

class StartCheckoutRequest extends FormRequest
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
            'plan_id' => $this->planIdRules($this->ensureTeamHasNoSubscription()),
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
    private function ensureTeamHasNoSubscription(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail): void {
            if ($this->team()->subscribed((string) config('billing.subscription_type'))) {
                $fail(__('errors.billing.plan_not_available'));
            }
        };
    }
}
