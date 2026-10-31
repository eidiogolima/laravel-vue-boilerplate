<?php

declare(strict_types=1);

use App\Actions\Billing\NotifyTeamOfFailedPaymentAction;
use App\Models\Team;
use App\Notifications\PaymentFailedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

it('notifies the owner of the team by email', function () {
    Notification::fake();
    $team = Team::factory()->create();

    app(NotifyTeamOfFailedPaymentAction::class)->handle($team);

    Notification::assertSentTo($team->owner, PaymentFailedNotification::class, function (PaymentFailedNotification $notification) use ($team): bool {
        return $notification->toMail($team->owner)->actionUrl === route('teams.billing.show', $team);
    });
});
