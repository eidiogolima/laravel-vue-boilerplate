<?php

declare(strict_types=1);

namespace App\Modules\Billing\Actions;

use App\Modules\Teams\Models\Team;

class FindTeamByStripeCustomerAction
{
    public function handle(string $stripeCustomerId): ?Team
    {
        return Team::query()->where('stripe_id', $stripeCustomerId)->first();
    }
}
