<?php

declare(strict_types=1);

use App\Actions\Billing\CancelTeamSubscriptionAction;
use App\Actions\Billing\CancelTeamSubscriptionNowAction;
use App\Actions\Billing\ResumeTeamSubscriptionAction;
use App\Actions\Billing\SwapTeamSubscriptionAction;
use App\Models\Plan;
use App\Models\Team;
use App\Services\Billing\StripeBillingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

it('swaps the subscription to the given plan', function () {
    $team = Team::factory()->create();
    $plan = Plan::factory()->create();
    $this->mock(StripeBillingService::class)->shouldReceive('swap')->once()->with($team, $plan);

    app(SwapTeamSubscriptionAction::class)->handle($team, $plan);
});

it('cancels the subscription', function () {
    $team = Team::factory()->create();
    $this->mock(StripeBillingService::class)->shouldReceive('cancel')->once()->with($team);

    app(CancelTeamSubscriptionAction::class)->handle($team);
});

it('resumes the subscription', function () {
    $team = Team::factory()->create();
    $this->mock(StripeBillingService::class)->shouldReceive('resume')->once()->with($team);

    app(ResumeTeamSubscriptionAction::class)->handle($team);
});

it('cancels the subscription immediately', function () {
    $team = Team::factory()->create();
    $this->mock(StripeBillingService::class)->shouldReceive('cancelNow')->once()->with($team);

    app(CancelTeamSubscriptionNowAction::class)->handle($team);
});
