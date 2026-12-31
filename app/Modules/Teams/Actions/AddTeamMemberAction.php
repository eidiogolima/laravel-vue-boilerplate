<?php

declare(strict_types=1);

namespace App\Modules\Teams\Actions;

use App\Modules\Teams\Enums\TeamRole;
use App\Modules\Teams\Models\Team;
use App\Modules\Users\Models\User;

class AddTeamMemberAction
{
    public function handle(Team $team, User $user, TeamRole $role): void
    {
        $team->users()->syncWithoutDetaching([
            $user->id => ['role' => $role->value],
        ]);
    }
}
