<?php

declare(strict_types=1);

use App\Modules\Billing\Actions\Plans\UpdatePlanAction;
use App\Modules\Billing\Models\Plan;
use App\Modules\Billing\Services\StripeBillingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

it('updates the plan and its stripe product', function () {
    $plan = Plan::factory()->create(['monthly_amount' => 2900]);
    $this->mock(StripeBillingService::class)
        ->shouldReceive('updateProduct')
        ->once()
        ->with(Mockery::on(fn (Plan $given): bool => $given->name === 'Renamed'));

    app(UpdatePlanAction::class)->handle($plan, 'Renamed', 'New text', 2900, 20, false);

    expect($plan->fresh())
        ->name->toBe('Renamed')
        ->description->toBe('New text')
        ->member_limit->toBe(20)
        ->is_active->toBeFalse();
});

it('replaces the stripe price when the amount changes', function () {
    $plan = Plan::factory()->create(['monthly_amount' => 2900, 'stripe_price_id' => 'price_old']);
    $service = $this->mock(StripeBillingService::class);
    $service->shouldReceive('updateProduct')->once();
    $service->shouldReceive('replacePrice')->once()->with(Mockery::type(Plan::class), 4900)->andReturn('price_new');

    app(UpdatePlanAction::class)->handle($plan, $plan->name, null, 4900, null, true);

    expect($plan->fresh())
        ->monthly_amount->toBe(4900)
        ->stripe_price_id->toBe('price_new');
});

it('does not call stripe for a free plan', function () {
    $plan = Plan::query()->where('is_default', true)->firstOrFail();
    $this->mock(StripeBillingService::class)->shouldNotReceive('updateProduct', 'replacePrice');

    app(UpdatePlanAction::class)->handle($plan, 'Starter', null, 0, 5, true);

    expect($plan->fresh()->name)->toBe('Starter');
});
