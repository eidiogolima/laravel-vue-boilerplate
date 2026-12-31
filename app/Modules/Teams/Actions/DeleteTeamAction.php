<?php

declare(strict_types=1);

namespace App\Modules\Teams\Actions;

use App\Modules\Billing\Actions\CancelAllTeamSubscriptionsAction;
use App\Modules\Teams\Models\Team;

class DeleteTeamAction
{
    public function __construct(private readonly CancelAllTeamSubscriptionsAction $cancelAllTeamSubscriptions) {}

    public function handle(Team $team): void
    {
        $this->cancelAllTeamSubscriptions->handle($team);

        $team->delete();
    }
}
