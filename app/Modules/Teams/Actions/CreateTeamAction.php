<?php

declare(strict_types=1);

namespace App\Modules\Teams\Actions;

use App\Modules\Teams\Enums\TeamRole;
use App\Modules\Teams\Models\Team;
use App\Modules\Users\Models\User;
use Illuminate\Support\Facades\DB;

class CreateTeamAction
{
    public function __construct(private readonly SwitchCurrentTeamAction $switchCurrentTeam) {}

    public function handle(User $owner, string $name): Team
    {
        return DB::transaction(function () use ($owner, $name): Team {
            $team = Team::query()->create([
                'name' => $name,
                'owner_id' => $owner->id,
            ]);

            $team->users()->attach($owner, ['role' => TeamRole::Owner->value]);

            $this->switchCurrentTeam->handle($owner, $team);

            return $team;
        });
    }
}
