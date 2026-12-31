<?php

declare(strict_types=1);

use App\Modules\Billing\Actions\CreateBillingPortalSessionAction;
use App\Modules\Billing\Services\StripeBillingService;
use App\Modules\Teams\Models\Team;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

it('creates a portal session that returns to the billing page', function () {
    $team = Team::factory()->create();
    $this->mock(StripeBillingService::class)
        ->shouldReceive('portalUrl')
        ->once()
        ->with($team, route('teams.billing.show', $team))
        ->andReturn('https://portal.test/session');

    expect(app(CreateBillingPortalSessionAction::class)->handle($team))->toBe('https://portal.test/session');
});
