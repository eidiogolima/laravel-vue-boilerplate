<?php

declare(strict_types=1);

namespace App\Actions\Teams;

use App\Models\Team;

class UpdateTeamAction
{
    public function handle(Team $team, string $name): Team
    {
        $team->update(['name' => $name]);

        return $team;
    }
}
