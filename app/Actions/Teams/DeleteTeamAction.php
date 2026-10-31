<?php

declare(strict_types=1);

namespace App\Actions\Teams;

use App\Models\Team;

class DeleteTeamAction
{
    public function handle(Team $team): void
    {
        $team->delete();
    }
}
