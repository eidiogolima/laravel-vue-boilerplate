<?php

declare(strict_types=1);

namespace App\Modules\Teams\Actions;

use App\Modules\Teams\Models\Team;
use App\Modules\Users\Models\User;

class SwitchCurrentTeamAction
{
    public function handle(User $user, Team $team): void
    {
        $user->forceFill(['current_team_id' => $team->id])->save();
    }
}
