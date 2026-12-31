<?php

declare(strict_types=1);

use App\Modules\Billing\Models\Plan;
use App\Modules\Billing\Services\StripeBillingService;
use App\Modules\Teams\Models\Team;
use App\Modules\Users\Models\User;

beforeEach(function () {
    $this->team = Team::factory()->create();
    subscribeTeamToPlan($this->team, Plan::factory()->create());
});

test('deleting a team cancels its subscription', function () {
    $this->mock(StripeBillingService::class)->shouldReceive('cancelSubscriptionNow')->once();

    $this->actingAs($this->team->owner)
        ->delete(route('teams.destroy', $this->team))
        ->assertRedirect(route('teams.index'));

    expect($this->team->fresh())->toBeNull();
});

test('deleting your own account cancels the subscriptions of your teams', function () {
    $this->mock(StripeBillingService::class)->shouldReceive('cancelSubscriptionNow')->once();
    $owner = $this->team->owner;

    $this->actingAs($owner)
        ->delete(route('profile.destroy'), ['password' => 'password'])
        ->assertRedirect('/');

    $this->assertGuest();
    expect($owner->fresh())->toBeNull();
});

test('an admin deleting a user cancels the subscriptions of their teams', function () {
    $this->mock(StripeBillingService::class)->shouldReceive('cancelSubscriptionNow')->once();
    $owner = $this->team->owner;

    $this->actingAs(User::factory()->admin()->create())
        ->delete(route('admin.users.destroy', $owner))
        ->assertRedirect(route('admin.users.index'));

    expect($owner->fresh())->toBeNull();
});

test('the account is kept and stays signed in when stripe fails', function () {
    $this->mock(StripeBillingService::class)
        ->shouldReceive('cancelSubscriptionNow')
        ->andThrow(new RuntimeException('stripe down'));
    $owner = $this->team->owner;

    $this->actingAs($owner)
        ->delete(route('profile.destroy'), ['password' => 'password'])
        ->assertServerError();

    $this->assertAuthenticatedAs($owner);
    expect($owner->fresh())->not->toBeNull()
        ->and($this->team->fresh())->not->toBeNull();
});
