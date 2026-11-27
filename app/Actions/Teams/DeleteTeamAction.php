<?php

declare(strict_types=1);

namespace App\Actions\Teams;

use App\Actions\Billing\CancelAllTeamSubscriptionsAction;
use App\Models\Team;

class DeleteTeamAction
{
    public function __construct(private readonly CancelAllTeamSubscriptionsAction $cancelAllTeamSubscriptions) {}

    public function handle(Team $team): void
    {
        $this->cancelAllTeamSubscriptions->handle($team);

        $team->delete();
    }
}
