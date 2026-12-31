<?php

declare(strict_types=1);

use App\Modules\Billing\Actions\CancelAllTeamSubscriptionsAction;
use App\Modules\Billing\Models\Plan;
use App\Modules\Billing\Services\StripeBillingService;
use App\Modules\Teams\Models\Team;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Cashier\Subscription;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

it('cancels every subscription that is still open in stripe', function (array $attributes) {
    $team = Team::factory()->create();
    $subscription = subscribeTeamToPlan($team, Plan::factory()->create(), $attributes);
    $this->mock(StripeBillingService::class)
        ->shouldReceive('cancelSubscriptionNow')
        ->once()
        ->with(Mockery::on(fn (Subscription $given): bool => $given->is($subscription)));

    app(CancelAllTeamSubscriptionsAction::class)->handle($team);
})->with([
    'active' => [[]],
    'trialing' => [['trial_ends_at' => now()->addDays(3)]],
    'past due' => [['stripe_status' => 'past_due']],
    'incomplete' => [['stripe_status' => 'incomplete']],
    'on grace period' => [['ends_at' => now()->addDays(3)]],
]);

it('ignores subscriptions that stripe already closed', function (string $status) {
    $team = Team::factory()->create();
    subscribeTeamToPlan($team, Plan::factory()->create(), ['stripe_status' => $status, 'ends_at' => now()->subDay()]);
    $this->mock(StripeBillingService::class)->shouldNotReceive('cancelSubscriptionNow');

    app(CancelAllTeamSubscriptionsAction::class)->handle($team);
})->with(['canceled', 'incomplete_expired']);

it('leaves the subscriptions of other teams alone', function () {
    subscribeTeamToPlan(Team::factory()->create(), Plan::factory()->create());
    $this->mock(StripeBillingService::class)->shouldNotReceive('cancelSubscriptionNow');

    app(CancelAllTeamSubscriptionsAction::class)->handle(Team::factory()->create());
});
