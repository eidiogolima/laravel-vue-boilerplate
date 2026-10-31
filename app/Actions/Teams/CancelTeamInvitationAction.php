<?php

declare(strict_types=1);

namespace App\Actions\Teams;

use App\Models\TeamInvitation;

class CancelTeamInvitationAction
{
    public function handle(TeamInvitation $invitation): void
    {
        $invitation->delete();
    }
}
