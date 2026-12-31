<?php

declare(strict_types=1);

namespace App\Modules\Users\Actions;

use App\Modules\Billing\Actions\CancelAllTeamSubscriptionsAction;
use App\Modules\Teams\Models\Team;
use App\Modules\Users\Models\User;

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
