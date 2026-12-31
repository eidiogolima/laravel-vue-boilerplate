<?php

declare(strict_types=1);

namespace App\Modules\Billing\Http\Requests\Admin\Plans;

use App\Modules\Billing\Actions\Plans\CountPlanSubscribersAction;
use App\Modules\Billing\Models\Plan;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class DestroyPlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('delete', $this->plan()) ?? false;
    }

    /**
     * @return array<string, array<int, ValidationRule|string>>
     */
    public function rules(): array
    {
        return [];
    }

    /**
     * @return array<int, Closure(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if (app(CountPlanSubscribersAction::class)->handle($this->plan()) > 0) {
                    $validator->errors()->add('plan', __('errors.plans.has_subscribers'));
                }
            },
        ];
    }

    public function plan(): Plan
    {
        /** @var Plan */
        return $this->route('plan');
    }
}
