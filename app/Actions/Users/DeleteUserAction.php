<?php

declare(strict_types=1);

namespace App\Actions\Users;

use App\Actions\Billing\CancelAllTeamSubscriptionsAction;
use App\Models\Team;
use App\Models\User;

class DeleteUserAction
{
    public function __construct(private readonly CancelAllTeamSubscriptionsAction $cancelAllTeamSubscriptions) {}

    public function handle(User $user): void
    {
        $user->ownedTeams()
            ->get()
            ->each(fn (Team $team) => $this->cancelAllTeamSubscriptions->handle($team));

        $user->delete();
    }
}
