<?php

declare(strict_types=1);

namespace App\Actions\Teams;

use App\Models\Team;
use App\Models\TeamMembership;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ListTeamMembersAction
{
    public const string PAGE_NAME = 'members_page';

    /**
     * @return LengthAwarePaginator<int, User&object{pivot: TeamMembership}>
     */
    public function handle(Team $team, int $perPage = 10): LengthAwarePaginator
    {
        return $team->users()
            ->orderBy('users.name')
            ->orderBy('users.id')
            ->paginate($perPage, pageName: self::PAGE_NAME)
            ->withQueryString();
    }
}
