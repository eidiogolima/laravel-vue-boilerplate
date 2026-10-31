<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Enums\BillingPlan;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin BillingPlan
 */
class BillingPlanResource extends JsonResource
{
    /**
     * @return array<string, int|string|bool|null>
     */
    public function toArray(Request $request): array
    {
        return [
            'value' => $this->value,
            'name' => __($this->translationKey().'.name'),
            'description' => __($this->translationKey().'.description'),
            'monthly_amount' => $this->monthlyAmount(),
            'member_limit' => $this->memberLimit(),
            'is_paid' => $this->isPaid(),
        ];
    }
}
