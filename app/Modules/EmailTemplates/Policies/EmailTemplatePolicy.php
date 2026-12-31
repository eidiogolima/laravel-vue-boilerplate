<?php

declare(strict_types=1);

namespace App\Modules\EmailTemplates\Policies;

use App\Modules\EmailTemplates\Enums\EmailTemplate;
use App\Modules\Users\Models\User;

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
