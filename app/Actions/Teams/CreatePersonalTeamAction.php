<?php

declare(strict_types=1);

namespace App\Actions\Teams;

use App\Models\Team;
use App\Models\User;

class CreatePersonalTeamAction
{
    public function __construct(private readonly CreateTeamAction $createTeam) {}

    public function handle(User $user): Team
    {
        return $this->createTeam->handle($user, __('messages.team.personal_name', ['name' => $user->name]));
    }
}
