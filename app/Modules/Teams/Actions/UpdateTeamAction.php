<?php

declare(strict_types=1);

namespace App\Modules\Teams\Actions;

use App\Modules\Teams\Models\Team;

class UpdateTeamAction
{
    public function handle(Team $team, string $name): Team
    {
        $team->update(['name' => $name]);

        return $team;
    }
}
