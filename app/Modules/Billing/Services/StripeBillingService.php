<?php

declare(strict_types=1);

namespace App\Modules\Billing\Services;

use App\Modules\Billing\Models\Plan;
use App\Modules\Teams\Models\Team;
use Illuminate\Support\Collection;
use Laravel\Cashier\Cashier;
use Laravel\Cashier\Invoice;
use Laravel\Cashier\Subscription;

class StripeBillingService
{
    public function checkoutUrl(Team $team, Plan $plan, string $successUrl, string $cancelUrl): string
    {
        $builder = $team->newSubscription($this->subscriptionType(), (string) $plan->stripe_price_id);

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

    public function swap(Team $team, Plan $plan): void
    {
        $team->subscription($this->subscriptionType())?->swap((string) $plan->stripe_price_id);
    }

    public function cancel(Team $team): void
    {
        $team->subscription($this->subscriptionType())?->cancel();
    }

    public function cancelNow(Team $team): void
    {
        $team->subscription($this->subscriptionType())?->cancelNow();
    }

    public function cancelSubscriptionNow(Subscription $subscription): void
    {
        $subscription->cancelNow();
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

    /**
     * @return array{product_id: string, price_id: string}
     */
    public function createProductWithPrice(Plan $plan): array
    {
        $attributes = ['name' => $plan->name];

        if (filled($plan->description)) {
            $attributes['description'] = $plan->description;
        }

        $product = Cashier::stripe()->products->create($attributes);

        return [
            'product_id' => $product->id,
            'price_id' => $this->createPrice($product->id, $plan->monthly_amount),
        ];
    }

    public function updateProduct(Plan $plan): void
    {
        Cashier::stripe()->products->update((string) $plan->stripe_product_id, [
            'name' => $plan->name,
            'description' => filled($plan->description) ? $plan->description : null,
        ]);
    }

    public function replacePrice(Plan $plan, int $newAmount): string
    {
        $newPriceId = $this->createPrice((string) $plan->stripe_product_id, $newAmount);

        Cashier::stripe()->prices->update((string) $plan->stripe_price_id, ['active' => false]);

        return $newPriceId;
    }

    public function archiveProduct(Plan $plan): void
    {
        Cashier::stripe()->products->update((string) $plan->stripe_product_id, ['active' => false]);
    }

    private function createPrice(string $productId, int $amount): string
    {
        return Cashier::stripe()->prices->create([
            'product' => $productId,
            'unit_amount' => $amount,
            'currency' => config('cashier.currency'),
            'recurring' => ['interval' => 'month'],
        ])->id;
    }

    private function subscriptionType(): string
    {
        return (string) config('billing.subscription_type');
    }
}
