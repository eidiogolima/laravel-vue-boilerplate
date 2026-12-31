<?php

declare(strict_types=1);

namespace App\Modules\Billing\Policies;

use App\Modules\Users\Models\User;
use Laravel\Cashier\Subscription;

class SubscriptionPolicy
{
    public function viewAny(User $authenticatedUser): bool
    {
        return $authenticatedUser->isAdmin();
    }

    public function manage(User $authenticatedUser, Subscription $subscription): bool
    {
        return $authenticatedUser->isAdmin();
    }
}
