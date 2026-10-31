<?php

declare(strict_types=1);

use App\Actions\Billing\CreateCheckoutSessionAction;
use App\Enums\BillingPlan;
use App\Models\Team;
use App\Services\Billing\StripeBillingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

it('creates a checkout session that returns to the billing page', function () {
    $team = Team::factory()->create();
    $this->mock(StripeBillingService::class)
        ->shouldReceive('checkoutUrl')
        ->once()
        ->with($team, BillingPlan::Pro, route('teams.billing.show', $team), route('teams.billing.show', $team))
        ->andReturn('https://checkout.test/session');

    expect(app(CreateCheckoutSessionAction::class)->handle($team, BillingPlan::Pro))->toBe('https://checkout.test/session');
});
