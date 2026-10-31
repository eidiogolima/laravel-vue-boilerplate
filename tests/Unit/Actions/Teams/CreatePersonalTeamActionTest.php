<?php

declare(strict_types=1);

use App\Actions\Teams\CreatePersonalTeamAction;
use App\Enums\TeamRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

it('creates a personal team named after the user', function () {
    $user = User::factory()->create(['name' => 'Maria']);

    $team = app(CreatePersonalTeamAction::class)->handle($user);

    expect($team->name)->toBe(__('messages.team.personal_name', ['name' => 'Maria']))
        ->and($team->roleOf($user))->toBe(TeamRole::Owner)
        ->and($user->fresh()->current_team_id)->toBe($team->id);
});
