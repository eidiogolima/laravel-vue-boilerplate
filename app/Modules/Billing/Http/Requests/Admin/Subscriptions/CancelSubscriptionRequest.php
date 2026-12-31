<?php

declare(strict_types=1);

namespace App\Modules\Billing\Http\Requests\Admin\Subscriptions;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Laravel\Cashier\Subscription;

class CancelSubscriptionRequest extends FormRequest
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
        return [
            'immediately' => ['boolean'],
        ];
    }

    public function immediately(): bool
    {
        return $this->boolean('immediately');
    }

    public function subscription(): Subscription
    {
        /** @var Subscription */
        return $this->route('subscription');
    }
}
