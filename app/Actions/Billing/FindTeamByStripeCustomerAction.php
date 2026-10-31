<?php

declare(strict_types=1);

namespace App\Actions\Billing;

use App\Models\Team;

class FindTeamByStripeCustomerAction
{
    public function handle(string $stripeCustomerId): ?Team
    {
        return Team::query()->where('stripe_id', $stripeCustomerId)->first();
    }
}
