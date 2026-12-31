<?php

declare(strict_types=1);

namespace App\Modules\Billing\Http\Resources;

use App\Modules\Billing\Enums\SubscriptionStatus;
use App\Modules\Billing\Models\Plan;
use App\Modules\Teams\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Laravel\Cashier\Subscription;

/**
 * @mixin Subscription
 */
class AdminSubscriptionResource extends JsonResource
{
    /**
     * @return array<string, array<string, int|string>|int|string|bool|null>
     */
    public function toArray(Request $request): array
    {
        $status = SubscriptionStatus::fromSubscription($this->resource);
        $team = $this->resource->owner;
        $plan = $this->resource->getRelation('plan');

        return [
            'id' => $this->id,
            'status' => $status->value,
            'team' => $team instanceof Team ? ['id' => $team->id, 'name' => $team->name, 'owner_email' => $team->owner->email] : null,
            'plan' => $plan instanceof Plan ? ['id' => $plan->id, 'name' => $plan->name] : null,
            'trial_ends_at' => $this->trial_ends_at?->toIso8601String(),
            'ends_at' => $this->ends_at?->toIso8601String(),
            'created_at' => $this->created_at?->toIso8601String(),
            'can_cancel' => in_array($status, [SubscriptionStatus::Active, SubscriptionStatus::Trialing, SubscriptionStatus::PastDue], true),
            'can_resume' => $status === SubscriptionStatus::Cancelling,
            'can_change_plan' => ! in_array($status, [SubscriptionStatus::Canceled, SubscriptionStatus::Incomplete], true),
        ];
    }
}
