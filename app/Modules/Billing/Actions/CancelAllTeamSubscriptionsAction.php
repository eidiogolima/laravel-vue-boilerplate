<?php

declare(strict_types=1);

namespace App\Modules\Billing\Actions;

use App\Modules\Billing\Services\StripeBillingService;
use App\Modules\Teams\Models\Team;
use Laravel\Cashier\Subscription;

class CancelAllTeamSubscriptionsAction
{
    private const array CLOSED_STRIPE_STATUSES = ['canceled', 'incomplete_expired'];

    public function __construct(private readonly StripeBillingService $billing) {}

    public function handle(Team $team): void
    {
        Subscription::query()
            ->where('team_id', $team->id)
            ->whereNotIn('stripe_status', self::CLOSED_STRIPE_STATUSES)
            ->get()
            ->each(fn (Subscription $subscription) => $this->billing->cancelSubscriptionNow($subscription));
    }
}
