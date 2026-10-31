<?php

declare(strict_types=1);

namespace App\Actions\Teams;

use App\Models\Team;
use App\Models\User;

class RemoveTeamMemberAction
{
    public function handle(Team $team, User $member): void
    {
        $team->users()->detach($member->id);

        if ($member->current_team_id === $team->id) {
            $member->forceFill([
                'current_team_id' => $member->teams()->orderBy('teams.id')->value('teams.id'),
            ])->save();
        }
    }
}
