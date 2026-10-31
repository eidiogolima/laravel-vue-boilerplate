<?php

declare(strict_types=1);

use App\Actions\Teams\AddTeamMemberAction;
use App\Actions\Teams\UpdateTeamMemberRoleAction;
use App\Enums\TeamRole;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

it('changes the role of an existing member', function () {
    $team = Team::factory()->create();
    $member = User::factory()->create();
    app(AddTeamMemberAction::class)->handle($team, $member, TeamRole::Member);

    app(UpdateTeamMemberRoleAction::class)->handle($team, $member, TeamRole::Admin);

    expect($team->fresh()->roleOf($member))->toBe(TeamRole::Admin);
});
