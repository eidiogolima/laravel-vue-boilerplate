<?php

declare(strict_types=1);

use App\Modules\Billing\Actions\Subscriptions\ListSubscriptionsAction;
use App\Modules\Billing\Enums\SubscriptionStatus;
use App\Modules\Billing\Models\Plan;
use App\Modules\Teams\Models\Team;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

it('paginates subscriptions with their team and plan', function () {
    $plan = Plan::factory()->create();
    foreach (range(1, 3) as $ignored) {
        subscribeTeamToPlan(Team::factory()->create(), $plan);
    }

    $subscriptions = app(ListSubscriptionsAction::class)->handle(perPage: 2);

    expect($subscriptions->total())->toBe(3)
        ->and($subscriptions->items())->toHaveCount(2)
        ->and($subscriptions->items()[0]->getRelation('plan')->is($plan))->toBeTrue()
        ->and($subscriptions->items()[0]->owner)->toBeInstanceOf(Team::class);
});

it('filters by team name', function () {
    $plan = Plan::factory()->create();
    subscribeTeamToPlan(Team::factory()->create(['name' => 'Acme Corp']), $plan);
    subscribeTeamToPlan(Team::factory()->create(['name' => 'Globex']), $plan);

    expect(app(ListSubscriptionsAction::class)->handle('acme')->total())->toBe(1);
});

it('filters by status', function (SubscriptionStatus $status, int $expected) {
    $plan = Plan::factory()->create();
    subscribeTeamToPlan(Team::factory()->create(), $plan);
    subscribeTeamToPlan(Team::factory()->create(), $plan, ['trial_ends_at' => now()->addDays(3)]);
    subscribeTeamToPlan(Team::factory()->create(), $plan, ['ends_at' => now()->addDays(3)]);
    subscribeTeamToPlan(Team::factory()->create(), $plan, ['ends_at' => now()->subDay(), 'stripe_status' => 'canceled']);
    subscribeTeamToPlan(Team::factory()->create(), $plan, ['stripe_status' => 'past_due']);

    expect(app(ListSubscriptionsAction::class)->handle(status: $status)->total())->toBe($expected);
})->with([
    'trialing' => [SubscriptionStatus::Trialing, 1],
    'active' => [SubscriptionStatus::Active, 1],
    'cancelling' => [SubscriptionStatus::Cancelling, 1],
    'canceled' => [SubscriptionStatus::Canceled, 1],
    'past due' => [SubscriptionStatus::PastDue, 1],
    'incomplete' => [SubscriptionStatus::Incomplete, 0],
]);
