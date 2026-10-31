<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Actions\Billing\FindTeamByStripeCustomerAction;
use App\Actions\Billing\NotifyTeamOfFailedPaymentAction;
use Laravel\Cashier\Events\WebhookReceived;

class NotifyOwnerOfFailedPayment
{
    private const string PAYMENT_FAILED_EVENT = 'invoice.payment_failed';

    public function __construct(
        private readonly FindTeamByStripeCustomerAction $findTeamByStripeCustomer,
        private readonly NotifyTeamOfFailedPaymentAction $notifyTeamOfFailedPayment,
    ) {}

    public function handle(WebhookReceived $event): void
    {
        if (($event->payload['type'] ?? null) !== self::PAYMENT_FAILED_EVENT) {
            return;
        }

        $stripeCustomerId = $event->payload['data']['object']['customer'] ?? null;

        if (! is_string($stripeCustomerId)) {
            return;
        }

        $team = $this->findTeamByStripeCustomer->handle($stripeCustomerId);

        if ($team !== null) {
            $this->notifyTeamOfFailedPayment->handle($team);
        }
    }
}
