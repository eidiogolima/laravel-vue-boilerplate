<?php

declare(strict_types=1);

namespace App\Modules\Billing\Http\Requests\Admin\Plans;

use App\Modules\Billing\Concerns\PlanValidationRules;
use App\Modules\Billing\Models\Plan;
use Illuminate\Foundation\Http\FormRequest;

class StorePlanRequest extends FormRequest
{
    use PlanValidationRules;

    public function authorize(): bool
    {
        return $this->user()?->can('create', Plan::class) ?? false;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return $this->planRules();
    }
}
