<?php

declare(strict_types=1);

use App\Modules\Teams\Actions\AddTeamMemberAction;
use App\Modules\Teams\Actions\ListTeamMembersAction;
use App\Modules\Teams\Enums\TeamRole;
use App\Modules\Teams\Models\Team;
use App\Modules\Users\Models\User;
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
