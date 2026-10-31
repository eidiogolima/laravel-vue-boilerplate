<?php

declare(strict_types=1);

namespace App\Actions\Teams;

use App\Enums\TeamRole;
use App\Models\Team;
use App\Models\User;

class UpdateTeamMemberRoleAction
{
    public function handle(Team $team, User $member, TeamRole $role): void
    {
        $team->users()->updateExistingPivot($member->id, ['role' => $role->value]);
    }
}
