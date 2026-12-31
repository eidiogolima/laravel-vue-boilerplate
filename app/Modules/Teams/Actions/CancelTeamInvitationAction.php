<?php

declare(strict_types=1);

namespace App\Modules\Teams\Actions;

use App\Modules\Teams\Models\TeamInvitation;

class CancelTeamInvitationAction
{
    public function handle(TeamInvitation $invitation): void
    {
        $invitation->delete();
    }
}
