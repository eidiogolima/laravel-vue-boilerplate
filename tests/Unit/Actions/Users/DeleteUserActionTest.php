<?php

declare(strict_types=1);

use App\Actions\Users\DeleteUserAction;
use App\Models\Plan;
use App\Models\Team;
use App\Models\User;
use App\Services\Billing\StripeBillingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Cashier\Subscription;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

it('deletes the user', function () {
    $user = User::factory()->create();

    app(DeleteUserAction::class)->handle($user);

    expect($user->fresh())->toBeNull();
});

it('cancels the subscriptions of the teams the user owns before deleting', function () {
    $team = Team::factory()->create();
    $otherTeam = Team::factory()->create();
    $team->owner->teams()->attach($otherTeam, ['role' => 'member']);
    $subscription = subscribeTeamToPlan($team, Plan::factory()->create());
    subscribeTeamToPlan($otherTeam, Plan::factory()->create());
    $this->mock(StripeBillingService::class)
        ->shouldReceive('cancelSubscriptionNow')
        ->once()
        ->with(Mockery::on(fn (Subscription $given): bool => $given->is($subscription)));

    app(DeleteUserAction::class)->handle($team->owner);

    expect($team->fresh())->toBeNull()
        ->and($otherTeam->fresh())->not->toBeNull();
});

it('keeps the user when stripe cannot cancel a subscription', function () {
    $team = Team::factory()->create();
    subscribeTeamToPlan($team, Plan::factory()->create());
    $this->mock(StripeBillingService::class)
        ->shouldReceive('cancelSubscriptionNow')
        ->andThrow(new RuntimeException('stripe down'));

    expect(fn () => app(DeleteUserAction::class)->handle($team->owner))->toThrow(RuntimeException::class)
        ->and($team->owner->fresh())->not->toBeNull()
        ->and($team->fresh())->not->toBeNull();
});
