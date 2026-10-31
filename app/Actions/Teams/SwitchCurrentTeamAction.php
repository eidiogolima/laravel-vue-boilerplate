<?php

declare(strict_types=1);

namespace App\Actions\Teams;

use App\Models\Team;
use App\Models\User;

class SwitchCurrentTeamAction
{
    public function handle(User $user, Team $team): void
    {
        $user->forceFill(['current_team_id' => $team->id])->save();
    }
}
