<?php

declare(strict_types=1);

namespace App\Modules\Teams\Policies;

use App\Modules\Teams\Models\TeamInvitation;
use App\Modules\Users\Models\User;
use Illuminate\Auth\Access\Response;
use Illuminate\Support\Str;

class TeamInvitationPolicy
{
    public function accept(User $authenticatedUser, TeamInvitation $invitation): Response
    {
        if (Str::lower($authenticatedUser->email) !== Str::lower($invitation->email)) {
            return Response::deny(__('errors.team.invitation_email_mismatch'));
        }

        if ($invitation->isExpired()) {
            return Response::deny(__('errors.team.invitation_expired'));
        }

        return Response::allow();
    }

    public function cancel(User $authenticatedUser, TeamInvitation $invitation): bool
    {
        return $invitation->team->roleOf($authenticatedUser)?->canManageMembers() ?? false;
    }
}
