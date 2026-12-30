<?php

declare(strict_types=1);

namespace App\Actions\Teams;

use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class ListSwitchableTeamsAction
{
    public const LIMIT = 50;

    /**
     * @return Collection<int, Team>
     */
    public function handle(User $user): Collection
    {
        return $user->teams()
            ->orderBy('teams.name')
            ->orderBy('teams.id')
            ->limit(self::LIMIT)
            ->get();
    }
}
