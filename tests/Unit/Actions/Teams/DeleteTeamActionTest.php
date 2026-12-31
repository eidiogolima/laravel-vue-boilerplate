<?php

declare(strict_types=1);

use App\Modules\Billing\Models\Plan;
use App\Modules\Billing\Services\StripeBillingService;
use App\Modules\Teams\Actions\CreateTeamAction;
use App\Modules\Teams\Actions\DeleteTeamAction;
use App\Modules\Teams\Models\Team;
use App\Modules\Users\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

it('deletes the team, its memberships and clears the current team of members', function () {
    $owner = User::factory()->create();
    $team = app(CreateTeamAction::class)->handle($owner, 'Acme');

    app(DeleteTeamAction::class)->handle($team);

    expect($team->exists)->toBeFalse()
        ->and($team->fresh())->toBeNull()
        ->and($owner->fresh()->current_team_id)->toBeNull()
        ->and($owner->teams()->count())->toBe(0);
});

it('cancels the subscription before deleting the team', function () {
    $team = Team::factory()->create();
    subscribeTeamToPlan($team, Plan::factory()->create());
    $this->mock(StripeBillingService::class)->shouldReceive('cancelSubscriptionNow')->once();

    app(DeleteTeamAction::class)->handle($team);

    expect($team->fresh())->toBeNull();
});

it('keeps the team when stripe cannot cancel the subscription', function () {
    $team = Team::factory()->create();
    subscribeTeamToPlan($team, Plan::factory()->create());
    $this->mock(StripeBillingService::class)
        ->shouldReceive('cancelSubscriptionNow')
        ->andThrow(new RuntimeException('stripe down'));

    expect(fn () => app(DeleteTeamAction::class)->handle($team))->toThrow(RuntimeException::class)
        ->and($team->fresh())->not->toBeNull();
});
