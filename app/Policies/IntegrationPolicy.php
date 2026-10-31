<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\Integration;
use App\Models\User;

class IntegrationPolicy
{
    public function viewAny(User $authenticatedUser): bool
    {
        return $authenticatedUser->isAdmin();
    }

    public function view(User $authenticatedUser, Integration $integration): bool
    {
        return $authenticatedUser->isAdmin();
    }
}
