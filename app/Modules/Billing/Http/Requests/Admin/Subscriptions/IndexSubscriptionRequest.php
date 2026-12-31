<?php

declare(strict_types=1);

namespace App\Modules\Billing\Http\Requests\Admin\Subscriptions;

use App\Modules\Billing\Enums\SubscriptionStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;
use Laravel\Cashier\Subscription;

class IndexSubscriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('viewAny', Subscription::class) ?? false;
    }

    /**
     * @return array<string, array<int, ValidationRule|Enum|string>>
     */
    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::enum(SubscriptionStatus::class)],
        ];
    }

    public function search(): ?string
    {
        return $this->string('search')->trim()->toString() ?: null;
    }

    public function status(): ?SubscriptionStatus
    {
        return $this->enum('status', SubscriptionStatus::class);
    }
}
