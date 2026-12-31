<?php

declare(strict_types=1);

use App\Modules\Billing\Actions\Plans\CreatePlanAction;
use App\Modules\Billing\Models\Plan;
use App\Modules\Billing\Services\StripeBillingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

it('creates a paid plan together with its stripe product and price', function () {
    $this->mock(StripeBillingService::class)
        ->shouldReceive('createProductWithPrice')
        ->once()
        ->andReturn(['product_id' => 'prod_123', 'price_id' => 'price_123']);

    $plan = app(CreatePlanAction::class)->handle('Pro', 'For teams', 2900, 10, true);

    expect($plan->exists)->toBeTrue()
        ->and($plan->name)->toBe('Pro')
        ->and($plan->description)->toBe('For teams')
        ->and($plan->monthly_amount)->toBe(2900)
        ->and($plan->member_limit)->toBe(10)
        ->and($plan->stripe_product_id)->toBe('prod_123')
        ->and($plan->stripe_price_id)->toBe('price_123')
        ->and($plan->is_default)->toBeFalse();
});

it('creates a free plan without touching stripe', function () {
    $this->mock(StripeBillingService::class)->shouldNotReceive('createProductWithPrice');

    $plan = app(CreatePlanAction::class)->handle('Community', null, 0, null, false);

    expect($plan->stripe_product_id)->toBeNull()
        ->and($plan->stripe_price_id)->toBeNull()
        ->and($plan->member_limit)->toBeNull()
        ->and($plan->is_active)->toBeFalse();
});

it('does not persist the plan when stripe fails', function () {
    $this->mock(StripeBillingService::class)
        ->shouldReceive('createProductWithPrice')
        ->andThrow(new RuntimeException('stripe down'));

    expect(fn () => app(CreatePlanAction::class)->handle('Pro', null, 2900, null, true))->toThrow(RuntimeException::class)
        ->and(Plan::query()->where('name', 'Pro')->exists())->toBeFalse();
});
