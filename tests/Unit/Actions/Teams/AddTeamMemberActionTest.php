<?php

declare(strict_types=1);

use App\Modules\Teams\Actions\AddTeamMemberAction;
use App\Modules\Teams\Enums\TeamRole;
use App\Modules\Teams\Models\Team;
use App\Modules\Users\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

it('adds the user to the team with the given role', function () {
    $team = Team::factory()->create();
    $user = User::factory()->create();

    app(AddTeamMemberAction::class)->handle($team, $user, TeamRole::Admin);

    expect($team->roleOf($user))->toBe(TeamRole::Admin);
});
