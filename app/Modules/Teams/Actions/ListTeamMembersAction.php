<?php

declare(strict_types=1);

namespace App\Modules\Teams\Actions;

use App\Modules\Teams\Models\Team;
use App\Modules\Teams\Models\TeamMembership;
use App\Modules\Users\Models\User;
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
