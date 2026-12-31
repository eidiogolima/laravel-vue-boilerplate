<?php

declare(strict_types=1);

use App\Modules\Billing\Actions\ResolveTeamPlanAction;
use App\Modules\Billing\Models\Plan;
use App\Modules\Teams\Models\Team;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

it('resolves the default plan without a subscription', function () {
    $plan = app(ResolveTeamPlanAction::class)->handle(Team::factory()->create());

    expect($plan->is_default)->toBeTrue();
});

it('resolves the plan of an active subscription', function () {
    $team = Team::factory()->create();
    $plan = Plan::factory()->create();
    subscribeTeamToPlan($team, $plan);

    expect(app(ResolveTeamPlanAction::class)->handle($team)->is($plan))->toBeTrue();
});

it('keeps the plan during the grace period after cancelling', function () {
    $team = Team::factory()->create();
    $plan = Plan::factory()->create();
    subscribeTeamToPlan($team, $plan, ['ends_at' => now()->addWeek()]);

    expect(app(ResolveTeamPlanAction::class)->handle($team)->is($plan))->toBeTrue();
});

it('keeps the plan after its price changed, because the product stays the same', function () {
    $team = Team::factory()->create();
    $plan = Plan::factory()->create();
    subscribeTeamToPlan($team, $plan);
    $plan->update(['stripe_price_id' => 'price_replacement']);

    expect(app(ResolveTeamPlanAction::class)->handle($team)->is($plan))->toBeTrue();
});

it('falls back to the default plan when the subscription is over or its plan is unknown', function (array $attributes, bool $deletePlan) {
    $team = Team::factory()->create();
    $plan = Plan::factory()->create();
    subscribeTeamToPlan($team, $plan, $attributes);
    $deletePlan && $plan->delete();

    expect(app(ResolveTeamPlanAction::class)->handle($team)->is_default)->toBeTrue();
})->with([
    'ended' => [['ends_at' => now()->subDay(), 'stripe_status' => 'canceled'], false],
    'incomplete' => [['stripe_status' => 'incomplete_expired'], false],
    'deleted plan' => [[], true],
]);
