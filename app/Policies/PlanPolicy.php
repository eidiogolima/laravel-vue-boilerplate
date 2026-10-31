<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Plan;
use App\Models\User;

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
