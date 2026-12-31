<?php

declare(strict_types=1);

use App\Modules\Teams\Actions\AddTeamMemberAction;
use App\Modules\Teams\Actions\RemoveTeamMemberAction;
use App\Modules\Teams\Actions\SwitchCurrentTeamAction;
use App\Modules\Teams\Enums\TeamRole;
use App\Modules\Teams\Models\Team;
use App\Modules\Users\Models\User;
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
