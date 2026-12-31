<?php

declare(strict_types=1);

use App\Modules\Billing\Actions\Subscriptions\ResolveSubscriptionPlanAction;
use App\Modules\Billing\Models\Plan;
use App\Modules\Teams\Models\Team;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

it('resolves the plan through the product of the subscription item', function () {
    $plan = Plan::factory()->create();
    $subscription = subscribeTeamToPlan(Team::factory()->create(), $plan);

    expect(app(ResolveSubscriptionPlanAction::class)->handle($subscription)?->is($plan))->toBeTrue();
});

it('returns null when no plan matches the product', function () {
    $plan = Plan::factory()->create();
    $subscription = subscribeTeamToPlan(Team::factory()->create(), $plan);
    $plan->delete();

    expect(app(ResolveSubscriptionPlanAction::class)->handle($subscription))->toBeNull();
});
