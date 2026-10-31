<?php

declare(strict_types=1);

use App\Actions\Billing\CanTeamAddMemberAction;
use App\Actions\Teams\AddTeamMemberAction;
use App\Enums\TeamRole;
use App\Models\Plan;
use App\Models\Team;
use App\Models\TeamInvitation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

it('counts members and pending invitations against the plan limit', function () {
    $team = Team::factory()->create();
    app(AddTeamMemberAction::class)->handle($team, User::factory()->create(), TeamRole::Member);

    expect(app(CanTeamAddMemberAction::class)->handle($team))->toBeTrue();

    TeamInvitation::factory()->create(['team_id' => $team->id]);

    expect(app(CanTeamAddMemberAction::class)->handle($team))->toBeFalse();
});

it('ignores expired invitations', function () {
    $team = Team::factory()->create();
    app(AddTeamMemberAction::class)->handle($team, User::factory()->create(), TeamRole::Member);
    TeamInvitation::factory()->expired()->create(['team_id' => $team->id]);

    expect(app(CanTeamAddMemberAction::class)->handle($team))->toBeTrue();
});

it('has no limit on the business plan', function () {
    $team = Team::factory()->create();
    subscribeTeamToPlan($team, Plan::factory()->unlimited()->create());
    TeamInvitation::factory()->count(20)->create(['team_id' => $team->id]);

    expect(app(CanTeamAddMemberAction::class)->handle($team))->toBeTrue();
});
