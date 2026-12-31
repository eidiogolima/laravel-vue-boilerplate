<?php

declare(strict_types=1);

use App\Modules\Teams\Actions\AddTeamMemberAction;
use App\Modules\Teams\Actions\UpdateTeamMemberRoleAction;
use App\Modules\Teams\Enums\TeamRole;
use App\Modules\Teams\Models\Team;
use App\Modules\Users\Models\User;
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
