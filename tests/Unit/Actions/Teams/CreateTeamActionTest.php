<?php

declare(strict_types=1);

use App\Actions\Teams\CreateTeamAction;
use App\Enums\TeamRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

it('creates a team owned by the user and makes it the current team', function () {
    $owner = User::factory()->create();

    $team = app(CreateTeamAction::class)->handle($owner, 'Acme');

    expect($team->name)->toBe('Acme')
        ->and($team->owner_id)->toBe($owner->id)
        ->and($team->roleOf($owner))->toBe(TeamRole::Owner)
        ->and($owner->fresh()->current_team_id)->toBe($team->id);
});
