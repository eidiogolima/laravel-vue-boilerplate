<?php

declare(strict_types=1);

namespace App\Modules\Teams\Actions;

use App\Modules\Teams\Models\Team;
use App\Modules\Users\Models\User;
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
