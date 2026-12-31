<?php

declare(strict_types=1);

use App\Modules\Billing\Actions\Plans\DeletePlanAction;
use App\Modules\Billing\Models\Plan;
use App\Modules\Billing\Services\StripeBillingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

it('archives the stripe product and deletes a paid plan', function () {
    $plan = Plan::factory()->create();
    $this->mock(StripeBillingService::class)->shouldReceive('archiveProduct')->once()->with(Mockery::type(Plan::class));

    app(DeletePlanAction::class)->handle($plan);

    expect(Plan::query()->whereKey($plan->id)->exists())->toBeFalse();
});

it('deletes a free plan without touching stripe', function () {
    $plan = Plan::factory()->free()->create();
    $this->mock(StripeBillingService::class)->shouldNotReceive('archiveProduct');

    app(DeletePlanAction::class)->handle($plan);

    expect(Plan::query()->whereKey($plan->id)->exists())->toBeFalse();
});
