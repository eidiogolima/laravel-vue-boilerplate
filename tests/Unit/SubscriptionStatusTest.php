<?php

declare(strict_types=1);

use App\Modules\Billing\Enums\SubscriptionStatus;
use App\Modules\Billing\Models\Plan;
use App\Modules\Teams\Models\Team;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

it('derives the status from the subscription', function (array $attributes, SubscriptionStatus $expected) {
    $subscription = subscribeTeamToPlan(Team::factory()->create(), Plan::factory()->create(), $attributes);

    expect(SubscriptionStatus::fromSubscription($subscription))->toBe($expected);
})->with([
    'active' => [[], SubscriptionStatus::Active],
    'trialing' => [['trial_ends_at' => now()->addDays(3)], SubscriptionStatus::Trialing],
    'cancelling' => [['ends_at' => now()->addDays(3)], SubscriptionStatus::Cancelling],
    'canceled' => [['ends_at' => now()->subDay(), 'stripe_status' => 'canceled'], SubscriptionStatus::Canceled],
    'past due' => [['stripe_status' => 'past_due'], SubscriptionStatus::PastDue],
    'incomplete' => [['stripe_status' => 'incomplete'], SubscriptionStatus::Incomplete],
]);
