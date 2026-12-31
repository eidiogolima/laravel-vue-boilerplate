<?php

declare(strict_types=1);

namespace App\Modules\Teams\Actions;

use App\Modules\Teams\Models\Team;
use App\Modules\Teams\Models\TeamInvitation;
use App\Modules\Users\Models\User;
use Illuminate\Support\Facades\DB;

class AcceptTeamInvitationAction
{
    public function __construct(
        private readonly AddTeamMemberAction $addTeamMember,
        private readonly SwitchCurrentTeamAction $switchCurrentTeam,
    ) {}

    public function handle(TeamInvitation $invitation, User $user): Team
    {
        return DB::transaction(function () use ($invitation, $user): Team {
            $team = $invitation->team;

            $this->addTeamMember->handle($team, $user, $invitation->role);
            $this->switchCurrentTeam->handle($user, $team);

            $invitation->delete();

            return $team;
        });
    }
}
