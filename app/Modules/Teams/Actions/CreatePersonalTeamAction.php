<?php

declare(strict_types=1);

namespace App\Modules\Teams\Actions;

use App\Modules\Teams\Models\Team;
use App\Modules\Users\Models\User;

class CreatePersonalTeamAction
{
    public function __construct(private readonly CreateTeamAction $createTeam) {}

    public function handle(User $user): Team
    {
        return $this->createTeam->handle($user, __('messages.team.personal_name', ['name' => $user->name]));
    }
}
