<?php

declare(strict_types=1);

namespace App\Actions\Billing;

use App\Models\Team;
use App\Services\Billing\StripeBillingService;

class CreateBillingPortalSessionAction
{
    public function __construct(private readonly StripeBillingService $billing) {}

    public function handle(Team $team): string
    {
        return $this->billing->portalUrl($team, route('teams.billing.show', $team));
    }
}
