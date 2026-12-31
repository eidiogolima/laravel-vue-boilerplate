<?php

declare(strict_types=1);

namespace App\Modules\Integrations\Policies;

use App\Modules\Integrations\Enums\Integration;
use App\Modules\Users\Models\User;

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
