<?php

declare(strict_types=1);

use App\Actions\Teams\AddTeamMemberAction;
use App\Enums\TeamRole;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

it('adds the user to the team with the given role', function () {
    $team = Team::factory()->create();
    $user = User::factory()->create();

    app(AddTeamMemberAction::class)->handle($team, $user, TeamRole::Admin);

    expect($team->roleOf($user))->toBe(TeamRole::Admin);
});
