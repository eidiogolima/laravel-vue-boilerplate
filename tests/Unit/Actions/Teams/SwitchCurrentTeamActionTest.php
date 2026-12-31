<?php

declare(strict_types=1);

use App\Modules\Teams\Actions\SwitchCurrentTeamAction;
use App\Modules\Teams\Models\Team;
use App\Modules\Users\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

it('sets the given team as the current team of the user', function () {
    $user = User::factory()->create();
    $team = Team::factory()->create();

    app(SwitchCurrentTeamAction::class)->handle($user, $team);

    expect($user->fresh()->current_team_id)->toBe($team->id);
});
