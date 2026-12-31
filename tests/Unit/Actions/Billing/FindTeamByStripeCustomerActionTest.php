<?php

declare(strict_types=1);

use App\Modules\Billing\Actions\FindTeamByStripeCustomerAction;
use App\Modules\Teams\Models\Team;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

it('finds the team by its stripe customer id', function () {
    $team = Team::factory()->create(['stripe_id' => 'cus_123']);

    expect(app(FindTeamByStripeCustomerAction::class)->handle('cus_123')?->is($team))->toBeTrue()
        ->and(app(FindTeamByStripeCustomerAction::class)->handle('cus_unknown'))->toBeNull();
});
