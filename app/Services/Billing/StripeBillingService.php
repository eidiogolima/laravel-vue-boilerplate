<?php

declare(strict_types=1);

namespace App\Services\Billing;

use App\Enums\BillingPlan;
use App\Models\Team;
use Illuminate\Support\Collection;
use Laravel\Cashier\Invoice;

class StripeBillingService
{
    public function checkoutUrl(Team $team, BillingPlan $plan, string $successUrl, string $cancelUrl): string
    {
        $builder = $team->newSubscription($this->subscriptionType(), (string) $plan->priceId());

        $trialDays = (int) config('billing.trial_days');

        if ($trialDays > 0 && $team->subscriptions()->doesntExist()) {
            $builder->trialDays($trialDays);
        }

        return (string) $builder
            ->checkout(['success_url' => $successUrl, 'cancel_url' => $cancelUrl])
            ->asStripeCheckoutSession()
            ->url;
    }

    public function portalUrl(Team $team, string $returnUrl): string
    {
        return $team->billingPortalUrl($returnUrl);
    }

    public function swap(Team $team, BillingPlan $plan): void
    {
        $team->subscription($this->subscriptionType())?->swap((string) $plan->priceId());
    }

    public function cancel(Team $team): void
    {
        $team->subscription($this->subscriptionType())?->cancel();
    }

    public function resume(Team $team): void
    {
        $team->subscription($this->subscriptionType())?->resume();
    }

    /**
     * @return Collection<int, Invoice>
     */
    public function invoices(Team $team): Collection
    {
        return $team->hasStripeId() ? $team->invoicesIncludingPending() : new Collection;
    }

    private function subscriptionType(): string
    {
        return (string) config('billing.subscription_type');
    }
}
