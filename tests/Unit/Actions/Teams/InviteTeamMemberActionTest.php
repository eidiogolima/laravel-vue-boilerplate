<?php

declare(strict_types=1);

use App\Actions\Teams\InviteTeamMemberAction;
use App\Enums\TeamRole;
use App\Models\Team;
use App\Models\User;
use App\Notifications\TeamInvitationNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

it('creates an expiring invitation with a lowercase email and notifies the guest', function () {
    Notification::fake();
    $team = Team::factory()->create();
    $inviter = User::factory()->create();

    $invitation = app(InviteTeamMemberAction::class)->handle($team, $inviter, 'Guest@Example.com', TeamRole::Admin);

    expect($invitation->email)->toBe('guest@example.com')
        ->and($invitation->role)->toBe(TeamRole::Admin)
        ->and($invitation->invited_by)->toBe($inviter->id)
        ->and($invitation->token)->toHaveLength(64)
        ->and($invitation->isExpired())->toBeFalse()
        ->and($invitation->expires_at->isSameDay(now()->addDays(InviteTeamMemberAction::EXPIRATION_IN_DAYS)))->toBeTrue();

    Notification::assertSentOnDemand(TeamInvitationNotification::class);
});
