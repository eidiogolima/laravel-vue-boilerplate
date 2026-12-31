<?php

declare(strict_types=1);

namespace App\Modules\Billing\Http\Requests\Admin\Plans;

use App\Modules\Billing\Concerns\PlanValidationRules;
use App\Modules\Billing\Models\Plan;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePlanRequest extends FormRequest
{
    use PlanValidationRules {
        monthlyAmountInCents as private requestedMonthlyAmountInCents;
        isActive as private requestedIsActive;
    }

    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->plan()) ?? false;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            ...$this->planRules($this->plan()->isPaid() ? '0.01' : '0'),
            'is_active' => $this->plan()->is_default ? ['accepted'] : ['boolean'],
        ];
    }

    public function monthlyAmountInCents(): int
    {
        return $this->plan()->isPaid() ? $this->requestedMonthlyAmountInCents() : 0;
    }

    public function isActive(): bool
    {
        return $this->plan()->is_default || $this->requestedIsActive();
    }

    public function plan(): Plan
    {
        /** @var Plan */
        return $this->route('plan');
    }
}
