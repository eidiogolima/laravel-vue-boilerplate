<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\Plans;

use App\Concerns\PlanValidationRules;
use App\Models\Plan;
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
