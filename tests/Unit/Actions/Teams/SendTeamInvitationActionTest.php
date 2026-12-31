<?php

declare(strict_types=1);

use App\Modules\Teams\Actions\SendTeamInvitationAction;
use App\Modules\Teams\Models\TeamInvitation;
use App\Modules\Teams\Notifications\TeamInvitationNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

it('sends the invitation email with a link to accept it', function () {
    Notification::fake();
    $invitation = TeamInvitation::factory()->create(['email' => 'guest@example.com']);

    app(SendTeamInvitationAction::class)->handle($invitation);

    Notification::assertSentTo(
        new AnonymousNotifiable,
        TeamInvitationNotification::class,
        function (TeamInvitationNotification $notification, array $channels, AnonymousNotifiable $notifiable) use ($invitation): bool {
            $mail = $notification->toMail($notifiable);

            return $notifiable->routes['mail'] === 'guest@example.com'
                && $channels === ['mail']
                && $mail->actionUrl === route('team-invitations.accept', $invitation->token);
        },
    );
});
