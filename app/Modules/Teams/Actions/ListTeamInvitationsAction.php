<?php

declare(strict_types=1);

namespace App\Modules\Teams\Actions;

use App\Modules\Teams\Models\Team;
use App\Modules\Teams\Models\TeamInvitation;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ListTeamInvitationsAction
{
    public const string PAGE_NAME = 'invitations_page';

    /**
     * @return LengthAwarePaginator<int, TeamInvitation>
     */
    public function handle(Team $team, int $perPage = 10): LengthAwarePaginator
    {
        return $team->invitations()
            ->latest()
            ->latest('id')
            ->paginate($perPage, pageName: self::PAGE_NAME)
            ->withQueryString();
    }
}
