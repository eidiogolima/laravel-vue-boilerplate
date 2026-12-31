<?php

declare(strict_types=1);

namespace App\Modules\Teams\Actions;

use App\Modules\Teams\Models\TeamInvitation;
use App\Modules\Teams\Notifications\TeamInvitationNotification;
use Illuminate\Support\Facades\Notification;

class SendTeamInvitationAction
{
    public function handle(TeamInvitation $invitation): void
    {
        Notification::route('mail', $invitation->email)
            ->notify(new TeamInvitationNotification($invitation));
    }
}
