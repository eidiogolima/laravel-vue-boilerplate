<?php

declare(strict_types=1);

namespace App\Actions\Teams;

use App\Enums\TeamRole;
use App\Models\Team;
use App\Models\User;

class AddTeamMemberAction
{
    public function handle(Team $team, User $user, TeamRole $role): void
    {
        $team->users()->syncWithoutDetaching([
            $user->id => ['role' => $role->value],
        ]);
    }
}
