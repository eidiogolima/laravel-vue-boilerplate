<?php

declare(strict_types=1);

use App\Modules\Billing\Actions\Plans\CountPlanSubscribersAction;
use App\Modules\Billing\Models\Plan;
use App\Modules\Teams\Models\Team;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

it('counts the subscription items of the plan product', function () {
    $plan = Plan::factory()->create();
    subscribeTeamToPlan(Team::factory()->create(), $plan);
    subscribeTeamToPlan(Team::factory()->create(), $plan);
    subscribeTeamToPlan(Team::factory()->create(), Plan::factory()->create());

    expect(app(CountPlanSubscribersAction::class)->handle($plan))->toBe(2);
});

it('counts nothing for free plans', function () {
    expect(app(CountPlanSubscribersAction::class)->handle(Plan::factory()->free()->create()))->toBe(0);
});
