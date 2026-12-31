<?php

declare(strict_types=1);

namespace App\Modules\Billing\Http\Requests\Admin\Subscriptions;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Laravel\Cashier\Subscription;

class ResumeSubscriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage', $this->subscription()) ?? false;
    }

    /**
     * @return array<string, array<int, ValidationRule|string>>
     */
    public function rules(): array
    {
        return [];
    }

    public function subscription(): Subscription
    {
        /** @var Subscription */
        return $this->route('subscription');
    }
}
