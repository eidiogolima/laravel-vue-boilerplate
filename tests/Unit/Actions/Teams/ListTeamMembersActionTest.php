<?php

declare(strict_types=1);

use App\Actions\Teams\AddTeamMemberAction;
use App\Actions\Teams\ListTeamMembersAction;
use App\Enums\TeamRole;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

it('paginates the team members with their role', function () {
    $team = Team::factory()->create();
    app(AddTeamMemberAction::class)->handle($team, User::factory()->create(), TeamRole::Member);
    app(AddTeamMemberAction::class)->handle($team, User::factory()->create(), TeamRole::Admin);

    $members = app(ListTeamMembersAction::class)->handle($team, 2);

    expect($members->total())->toBe(3)
        ->and($members->items())->toHaveCount(2)
        ->and($members->items()[0]->pivot->role)->toBeInstanceOf(TeamRole::class);
});
