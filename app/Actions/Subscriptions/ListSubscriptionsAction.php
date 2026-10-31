<?php

declare(strict_types=1);

namespace App\Actions\Subscriptions;

use App\Enums\SubscriptionStatus;
use App\Models\Plan;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Laravel\Cashier\Subscription;

class ListSubscriptionsAction
{
    /**
     * @return LengthAwarePaginator<int, Subscription>
     */
    public function handle(?string $search = null, ?SubscriptionStatus $status = null, int $perPage = 15): LengthAwarePaginator
    {
        $subscriptions = Subscription::query()
            ->with(['owner', 'items'])
            ->when(filled($search), fn (Builder $query) => $query->whereHas(
                'owner',
                fn (Builder $owner) => $owner->whereLike('name', "%{$search}%"),
            ))
            ->when($status !== null, fn (Builder $query) => $status?->applyTo($query))
            ->latest()
            ->latest('id')
            ->paginate($perPage)
            ->withQueryString();

        $plansByProduct = Plan::query()
            ->whereIn('stripe_product_id', $subscriptions->getCollection()->flatMap(
                fn (Subscription $subscription) => $subscription->items->map(fn ($item) => $item->getAttribute('stripe_product')),
            ))
            ->get()
            ->keyBy('stripe_product_id');

        $subscriptions->getCollection()->each(fn (Subscription $subscription) => $subscription->setRelation(
            'plan',
            $plansByProduct->get($subscription->items->first()?->getAttribute('stripe_product')),
        ));

        return $subscriptions;
    }
}
