<?php

declare(strict_types=1);

use App\Modules\Teams\Actions\ListTeamInvitationsAction;
use App\Modules\Teams\Models\Team;
use App\Modules\Teams\Models\TeamInvitation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

it('paginates only the invitations of the given team', function () {
    $team = Team::factory()->create();
    TeamInvitation::factory()->count(3)->create(['team_id' => $team->id]);
    TeamInvitation::factory()->create();

    $invitations = app(ListTeamInvitationsAction::class)->handle($team, 2);

    expect($invitations->total())->toBe(3)
        ->and($invitations->items())->toHaveCount(2);
});
