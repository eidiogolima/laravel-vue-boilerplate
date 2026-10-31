<?php

declare(strict_types=1);

use App\Actions\Teams\CreateTeamAction;
use App\Actions\Teams\DeleteTeamAction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

it('deletes the team, its memberships and clears the current team of members', function () {
    $owner = User::factory()->create();
    $team = app(CreateTeamAction::class)->handle($owner, 'Acme');

    app(DeleteTeamAction::class)->handle($team);

    expect($team->exists)->toBeFalse()
        ->and($team->fresh())->toBeNull()
        ->and($owner->fresh()->current_team_id)->toBeNull()
        ->and($owner->teams()->count())->toBe(0);
});
