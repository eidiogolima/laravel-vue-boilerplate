<?php

declare(strict_types=1);

use App\Modules\Billing\Actions\CreateCheckoutSessionAction;
use App\Modules\Billing\Models\Plan;
use App\Modules\Billing\Services\StripeBillingService;
use App\Modules\Teams\Models\Team;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

it('creates a checkout session that returns to the billing page', function () {
    $team = Team::factory()->create();
    $plan = Plan::factory()->create();
    $this->mock(StripeBillingService::class)
        ->shouldReceive('checkoutUrl')
        ->once()
        ->with($team, $plan, route('teams.billing.show', $team), route('teams.billing.show', $team))
        ->andReturn('https://checkout.test/session');

    expect(app(CreateCheckoutSessionAction::class)->handle($team, $plan))->toBe('https://checkout.test/session');
});
