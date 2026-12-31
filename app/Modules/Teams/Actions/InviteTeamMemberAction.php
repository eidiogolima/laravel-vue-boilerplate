<?php

declare(strict_types=1);

namespace App\Modules\Teams\Actions;

use App\Modules\Teams\Enums\TeamRole;
use App\Modules\Teams\Models\Team;
use App\Modules\Teams\Models\TeamInvitation;
use App\Modules\Users\Models\User;
use Illuminate\Support\Str;

class InviteTeamMemberAction
{
    public const int EXPIRATION_IN_DAYS = 7;

    public function __construct(private readonly SendTeamInvitationAction $sendTeamInvitation) {}

    public function handle(Team $team, User $inviter, string $email, TeamRole $role): TeamInvitation
    {
        $invitation = $team->invitations()->create([
            'email' => Str::lower($email),
            'role' => $role,
            'token' => Str::random(64),
            'invited_by' => $inviter->id,
            'expires_at' => now()->addDays(self::EXPIRATION_IN_DAYS),
        ]);

        $this->sendTeamInvitation->handle($invitation);

        return $invitation;
    }
}
