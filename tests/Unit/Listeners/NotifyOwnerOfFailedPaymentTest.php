<?php

declare(strict_types=1);

use App\Modules\Billing\Listeners\NotifyOwnerOfFailedPayment;
use App\Modules\Billing\Notifications\PaymentFailedNotification;
use App\Modules\Teams\Models\Team;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Laravel\Cashier\Events\WebhookReceived;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

it('notifies the owner when a payment fails', function () {
    Notification::fake();
    $team = Team::factory()->create(['stripe_id' => 'cus_123']);

    app(NotifyOwnerOfFailedPayment::class)->handle(new WebhookReceived([
        'type' => 'invoice.payment_failed',
        'data' => ['object' => ['customer' => 'cus_123']],
    ]));

    Notification::assertSentTo($team->owner, PaymentFailedNotification::class);
});

it('ignores other events, unknown customers and malformed payloads', function (array $payload) {
    Notification::fake();
    Team::factory()->create(['stripe_id' => 'cus_123']);

    app(NotifyOwnerOfFailedPayment::class)->handle(new WebhookReceived($payload));

    Notification::assertNothingSent();
})->with([
    'other event' => [['type' => 'invoice.paid', 'data' => ['object' => ['customer' => 'cus_123']]]],
    'unknown customer' => [['type' => 'invoice.payment_failed', 'data' => ['object' => ['customer' => 'cus_other']]]],
    'missing customer' => [['type' => 'invoice.payment_failed', 'data' => ['object' => []]]],
]);
