<?php

declare(strict_types=1);

namespace App\Actions\Teams;

use App\Models\Team;
use App\Models\TeamInvitation;
use App\Models\User;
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
