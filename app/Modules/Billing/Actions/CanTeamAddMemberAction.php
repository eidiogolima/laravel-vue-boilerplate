<?php

declare(strict_types=1);

namespace App\Modules\Billing\Actions;

use App\Modules\Teams\Models\Team;

class CanTeamAddMemberAction
{
    public function __construct(private readonly ResolveTeamPlanAction $resolveTeamPlan) {}

    public function handle(Team $team): bool
    {
        $limit = $this->resolveTeamPlan->handle($team)->member_limit;

        if ($limit === null) {
            return true;
        }

        $reservedSeats = $team->users()->count() + $team->invitations()->where('expires_at', '>=', now())->count();

        return $reservedSeats < $limit;
    }
}
