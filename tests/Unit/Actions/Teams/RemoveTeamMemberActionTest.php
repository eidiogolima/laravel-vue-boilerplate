<?php

declare(strict_types=1);

use App\Actions\Teams\AddTeamMemberAction;
use App\Actions\Teams\RemoveTeamMemberAction;
use App\Actions\Teams\SwitchCurrentTeamAction;
use App\Enums\TeamRole;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

it('removes the member from the team', function () {
    $team = Team::factory()->create();
    $member = User::factory()->create();
    app(AddTeamMemberAction::class)->handle($team, $member, TeamRole::Member);

    app(RemoveTeamMemberAction::class)->handle($team, $member);

    expect($member->teams()->count())->toBe(0);
});

it('moves the current team of the removed member to another team', function () {
    $removedFrom = Team::factory()->create();
    $other = Team::factory()->create();
    $member = User::factory()->create();
    app(AddTeamMemberAction::class)->handle($removedFrom, $member, TeamRole::Member);
    app(AddTeamMemberAction::class)->handle($other, $member, TeamRole::Member);
    app(SwitchCurrentTeamAction::class)->handle($member, $removedFrom);

    app(RemoveTeamMemberAction::class)->handle($removedFrom, $member->fresh());

    expect($member->fresh()->current_team_id)->toBe($other->id);
});

it('clears the current team when the member has no other team', function () {
    $team = Team::factory()->create();
    $member = User::factory()->create();
    app(AddTeamMemberAction::class)->handle($team, $member, TeamRole::Member);
    app(SwitchCurrentTeamAction::class)->handle($member, $team);

    app(RemoveTeamMemberAction::class)->handle($team, $member->fresh());

    expect($member->fresh()->current_team_id)->toBeNull();
});
