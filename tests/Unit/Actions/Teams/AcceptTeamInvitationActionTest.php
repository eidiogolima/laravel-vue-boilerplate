<?php

declare(strict_types=1);

use App\Modules\Teams\Actions\AcceptTeamInvitationAction;
use App\Modules\Teams\Enums\TeamRole;
use App\Modules\Teams\Models\TeamInvitation;
use App\Modules\Users\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

it('adds the user to the team with the invited role, switches to it and consumes the invitation', function () {
    $user = User::factory()->create();
    $invitation = TeamInvitation::factory()->create(['email' => $user->email, 'role' => TeamRole::Admin]);

    $team = app(AcceptTeamInvitationAction::class)->handle($invitation, $user);

    expect($team->is($invitation->team))->toBeTrue()
        ->and($team->roleOf($user))->toBe(TeamRole::Admin)
        ->and($user->fresh()->current_team_id)->toBe($team->id)
        ->and($invitation->fresh())->toBeNull();
});
