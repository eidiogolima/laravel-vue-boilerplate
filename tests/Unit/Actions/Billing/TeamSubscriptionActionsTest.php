<?php

declare(strict_types=1);

use App\Actions\Billing\CancelTeamSubscriptionAction;
use App\Actions\Billing\ResumeTeamSubscriptionAction;
use App\Actions\Billing\SwapTeamSubscriptionAction;
use App\Enums\BillingPlan;
use App\Models\Team;
use App\Services\Billing\StripeBillingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

it('swaps the subscription to the given plan', function () {
    $team = Team::factory()->create();
    $this->mock(StripeBillingService::class)->shouldReceive('swap')->once()->with($team, BillingPlan::Business);

    app(SwapTeamSubscriptionAction::class)->handle($team, BillingPlan::Business);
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
