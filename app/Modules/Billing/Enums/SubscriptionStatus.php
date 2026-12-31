<?php

declare(strict_types=1);

namespace App\Modules\Billing\Enums;

use Illuminate\Database\Eloquent\Builder;
use Laravel\Cashier\Subscription;

enum SubscriptionStatus: string
{
    case Trialing = 'trialing';
    case Active = 'active';
    case PastDue = 'past_due';
    case Cancelling = 'cancelling';
    case Canceled = 'canceled';
    case Incomplete = 'incomplete';

    /**
     * @param  Builder<Subscription>  $query
     * @return Builder<Subscription>
     */
    public function applyTo(Builder $query): Builder
    {
        return match ($this) {
            self::Trialing => $query->onTrial(),
            self::Active => $query->active()->notOnTrial()->notOnGracePeriod(),
            self::PastDue => $query->pastDue(),
            self::Cancelling => $query->onGracePeriod(),
            self::Canceled => $query->ended(),
            self::Incomplete => $query->incomplete(),
        };
    }

    public static function fromSubscription(Subscription $subscription): self
    {
        return match (true) {
            $subscription->ended() => self::Canceled,
            $subscription->onGracePeriod() => self::Cancelling,
            $subscription->pastDue() => self::PastDue,
            $subscription->incomplete() => self::Incomplete,
            $subscription->onTrial() => self::Trialing,
            default => self::Active,
        };
    }
}
