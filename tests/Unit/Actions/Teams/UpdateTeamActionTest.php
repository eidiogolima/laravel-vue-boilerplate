<?php

declare(strict_types=1);

use App\Actions\Teams\UpdateTeamAction;
use App\Models\Team;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

it('renames the team', function () {
    $team = Team::factory()->create(['name' => 'Old']);

    app(UpdateTeamAction::class)->handle($team, 'New');

    expect($team->fresh()->name)->toBe('New');
});
