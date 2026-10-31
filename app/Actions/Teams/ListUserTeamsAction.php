<?php

declare(strict_types=1);

namespace App\Actions\Teams;

use App\Models\Team;
use App\Models\TeamMembership;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ListUserTeamsAction
{
    /**
     * @return LengthAwarePaginator<int, Team&object{pivot: TeamMembership}>
     */
    public function handle(User $user, int $perPage = 15): LengthAwarePaginator
    {
        return $user->teams()
            ->withCount('users')
            ->orderBy('teams.name')
            ->orderBy('teams.id')
            ->paginate($perPage)
            ->withQueryString();
    }
}
