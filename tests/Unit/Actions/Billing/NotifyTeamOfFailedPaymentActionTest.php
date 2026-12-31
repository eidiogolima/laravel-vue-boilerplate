<?php

declare(strict_types=1);

use App\Modules\Billing\Actions\NotifyTeamOfFailedPaymentAction;
use App\Modules\Billing\Notifications\PaymentFailedNotification;
use App\Modules\Teams\Models\Team;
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
