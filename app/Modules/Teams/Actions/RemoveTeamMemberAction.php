<?php

declare(strict_types=1);

namespace App\Modules\Teams\Actions;

use App\Modules\Teams\Models\Team;
use App\Modules\Users\Models\User;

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
