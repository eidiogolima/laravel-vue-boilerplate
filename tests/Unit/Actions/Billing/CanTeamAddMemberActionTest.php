<?php

declare(strict_types=1);

use App\Modules\Billing\Actions\CanTeamAddMemberAction;
use App\Modules\Billing\Models\Plan;
use App\Modules\Teams\Actions\AddTeamMemberAction;
use App\Modules\Teams\Enums\TeamRole;
use App\Modules\Teams\Models\Team;
use App\Modules\Teams\Models\TeamInvitation;
use App\Modules\Users\Models\User;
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
