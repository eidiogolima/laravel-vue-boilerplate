<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\EmailTemplate;
use App\Models\User;

class EmailTemplatePolicy
{
    public function viewAny(User $authenticatedUser): bool
    {
        return $authenticatedUser->isAdmin();
    }

    public function view(User $authenticatedUser, EmailTemplate $emailTemplate): bool
    {
        return $authenticatedUser->isAdmin();
    }

    public function sendTest(User $authenticatedUser, EmailTemplate $emailTemplate): bool
    {
        return $authenticatedUser->isAdmin();
    }
}
