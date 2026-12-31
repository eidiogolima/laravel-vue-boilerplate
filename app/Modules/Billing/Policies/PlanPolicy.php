<?php

declare(strict_types=1);

namespace App\Modules\Billing\Policies;

use App\Modules\Billing\Models\Plan;
use App\Modules\Users\Models\User;

class PlanPolicy
{
    public function viewAny(User $authenticatedUser): bool
    {
        return $authenticatedUser->isAdmin();
    }

    public function create(User $authenticatedUser): bool
    {
        return $authenticatedUser->isAdmin();
    }

    public function update(User $authenticatedUser, Plan $plan): bool
    {
        return $authenticatedUser->isAdmin();
    }

    public function delete(User $authenticatedUser, Plan $plan): bool
    {
        return $authenticatedUser->isAdmin() && ! $plan->is_default;
    }
}
