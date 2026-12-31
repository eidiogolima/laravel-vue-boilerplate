<?php

declare(strict_types=1);

namespace App\Modules\Teams\Policies;

use App\Modules\Teams\Enums\TeamRole;
use App\Modules\Teams\Models\Team;
use App\Modules\Users\Models\User;

class TeamPolicy
{
    public function viewAny(User $authenticatedUser): bool
    {
        return true;
    }

    public function create(User $authenticatedUser): bool
    {
        return true;
    }

    public function view(User $authenticatedUser, Team $team): bool
    {
        return $team->roleOf($authenticatedUser) !== null;
    }

    public function update(User $authenticatedUser, Team $team): bool
    {
        return $this->canManageMembers($authenticatedUser, $team);
    }

    public function delete(User $authenticatedUser, Team $team): bool
    {
        return $team->roleOf($authenticatedUser) === TeamRole::Owner;
    }

    public function manageMembers(User $authenticatedUser, Team $team): bool
    {
        return $this->canManageMembers($authenticatedUser, $team);
    }

    public function updateMemberRole(User $authenticatedUser, Team $team, User $member): bool
    {
        return $team->roleOf($authenticatedUser) === TeamRole::Owner
            && $team->roleOf($member) !== null
            && $team->roleOf($member) !== TeamRole::Owner;
    }

    public function removeMember(User $authenticatedUser, Team $team, User $member): bool
    {
        $memberRole = $team->roleOf($member);
        $authenticatedUserRole = $team->roleOf($authenticatedUser);

        if ($memberRole === null || $memberRole === TeamRole::Owner || $authenticatedUserRole === null) {
            return false;
        }

        return $authenticatedUser->is($member)
            || $authenticatedUserRole === TeamRole::Owner
            || ($authenticatedUserRole === TeamRole::Admin && $memberRole === TeamRole::Member);
    }

    public function viewBilling(User $authenticatedUser, Team $team): bool
    {
        return $this->canManageMembers($authenticatedUser, $team);
    }

    public function manageBilling(User $authenticatedUser, Team $team): bool
    {
        return $team->roleOf($authenticatedUser) === TeamRole::Owner;
    }

    private function canManageMembers(User $authenticatedUser, Team $team): bool
    {
        return $team->roleOf($authenticatedUser)?->canManageMembers() ?? false;
    }
}
