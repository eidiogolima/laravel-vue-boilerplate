<?php

declare(strict_types=1);

namespace App\Modules\Billing\Http\Requests\Admin\Plans;

use App\Modules\Billing\Models\Plan;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SetDefaultPlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return ($this->user()?->can('update', $this->plan()) ?? false) && ! $this->plan()->isPaid();
    }

    /**
     * @return array<string, array<int, ValidationRule|string>>
     */
    public function rules(): array
    {
        return [];
    }

    public function plan(): Plan
    {
        /** @var Plan */
        return $this->route('plan');
    }
}
