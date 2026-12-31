<?php

declare(strict_types=1);

use App\Modules\Teams\Actions\UpdateTeamAction;
use App\Modules\Teams\Models\Team;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

it('renames the team', function () {
    $team = Team::factory()->create(['name' => 'Old']);

    app(UpdateTeamAction::class)->handle($team, 'New');

    expect($team->fresh()->name)->toBe('New');
});
