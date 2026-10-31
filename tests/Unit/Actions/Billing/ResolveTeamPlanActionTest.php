<?php

declare(strict_types=1);

use App\Actions\Billing\ResolveTeamPlanAction;
use App\Enums\BillingPlan;
use App\Models\Team;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

it('resolves the free plan without a subscription', function () {
    expect(app(ResolveTeamPlanAction::class)->handle(Team::factory()->create()))->toBe(BillingPlan::Free);
});

it('resolves the plan of an active subscription', function (BillingPlan $plan) {
    $team = Team::factory()->create();
    subscribeTeamToPlan($team, $plan);

    expect(app(ResolveTeamPlanAction::class)->handle($team))->toBe($plan);
})->with([BillingPlan::Pro, BillingPlan::Business]);

it('keeps the plan during the grace period after cancelling', function () {
    $team = Team::factory()->create();
    subscribeTeamToPlan($team, BillingPlan::Pro, ['ends_at' => now()->addWeek()]);

    expect(app(ResolveTeamPlanAction::class)->handle($team))->toBe(BillingPlan::Pro);
});

it('falls back to the free plan when the subscription is over or unknown', function (array $attributes) {
    $team = Team::factory()->create();
    subscribeTeamToPlan($team, BillingPlan::Pro, $attributes);

    expect(app(ResolveTeamPlanAction::class)->handle($team))->toBe(BillingPlan::Free);
})->with([
    'ended' => [['ends_at' => now()->subDay(), 'stripe_status' => 'canceled']],
    'incomplete' => [['stripe_status' => 'incomplete_expired']],
    'unknown price' => [['stripe_price' => 'price_unknown']],
]);
