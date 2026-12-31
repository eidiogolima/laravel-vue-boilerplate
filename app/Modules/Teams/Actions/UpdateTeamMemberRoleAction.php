<?php

declare(strict_types=1);

namespace App\Modules\Teams\Actions;

use App\Modules\Teams\Enums\TeamRole;
use App\Modules\Teams\Models\Team;
use App\Modules\Users\Models\User;

class UpdateTeamMemberRoleAction
{
    public function handle(Team $team, User $member, TeamRole $role): void
    {
        $team->users()->updateExistingPivot($member->id, ['role' => $role->value]);
    }
}
