<?php

declare(strict_types=1);

use App\Modules\Billing\Models\Plan;
use App\Modules\Billing\Services\StripeBillingService;
use App\Modules\Teams\Models\Team;
use App\Modules\Users\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('guests are redirected to the login page', function (string $method, string $routeName) {
    $subscription = subscribeTeamToPlan(Team::factory()->create(), Plan::factory()->create());

    $this->{$method}(route($routeName, ['subscription' => $subscription]))
        ->assertRedirect(route('login'));
})->with([
    ['get', 'admin.subscriptions.index'],
    ['patch', 'admin.subscriptions.cancel'],
    ['patch', 'admin.subscriptions.resume'],
    ['put', 'admin.subscriptions.plan.update'],
]);

test('regular users cannot manage subscriptions', function (string $method, string $routeName) {
    $this->mock(StripeBillingService::class)->shouldNotReceive('cancel', 'cancelNow', 'resume', 'swap');
    $subscription = subscribeTeamToPlan(Team::factory()->create(), Plan::factory()->create());

    $this->actingAs(User::factory()->create())
        ->{$method}(route($routeName, ['subscription' => $subscription]))
        ->assertForbidden();
})->with([
    ['get', 'admin.subscriptions.index'],
    ['patch', 'admin.subscriptions.cancel'],
    ['patch', 'admin.subscriptions.resume'],
    ['put', 'admin.subscriptions.plan.update'],
]);

test('admins can list subscriptions with pagination, filters and their plan', function () {
    $plan = Plan::factory()->create(['name' => 'Pro']);
    foreach (range(1, 16) as $ignored) {
        subscribeTeamToPlan(Team::factory()->create(), $plan);
    }
    subscribeTeamToPlan(Team::factory()->create(['name' => 'Searchable']), $plan, ['trial_ends_at' => now()->addDays(2)]);
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('admin.subscriptions.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/subscriptions/Index')
            ->has('subscriptions.data', 15)
            ->where('subscriptions.meta.total', 17)
            ->has('plans', 2)
            ->where('filters', ['search' => '', 'status' => ''])
            ->where('statuses', ['trialing', 'active', 'past_due', 'cancelling', 'canceled', 'incomplete'])
            ->has('subscriptions.data.0', fn (Assert $subscription) => $subscription
                ->hasAll(['id', 'status', 'team', 'plan', 'trial_ends_at', 'ends_at', 'created_at', 'can_cancel', 'can_resume', 'can_change_plan'])
                ->has('team', fn (Assert $team) => $team->hasAll(['id', 'name', 'owner_email']))
                ->where('plan.name', 'Pro')));

    $this->actingAs($admin)
        ->get(route('admin.subscriptions.index', ['search' => 'Searchable']))
        ->assertInertia(fn (Assert $page) => $page
            ->where('subscriptions.meta.total', 1)
            ->where('filters.search', 'Searchable')
            ->where('subscriptions.data.0.status', 'trialing'));

    $this->actingAs($admin)
        ->get(route('admin.subscriptions.index', ['status' => 'trialing']))
        ->assertInertia(fn (Assert $page) => $page->where('subscriptions.meta.total', 1));

    $this->actingAs($admin)
        ->get(route('admin.subscriptions.index', ['status' => 'unknown']))
        ->assertSessionHasErrors('status');
});

test('admins can cancel a subscription at the end of the period or immediately', function (bool $immediately, string $expectedCall) {
    $team = Team::factory()->create();
    $subscription = subscribeTeamToPlan($team, Plan::factory()->create());
    $this->mock(StripeBillingService::class)
        ->shouldReceive($expectedCall)
        ->once()
        ->with(Mockery::on(fn (Team $given): bool => $given->is($team)));

    $this->actingAs(User::factory()->admin()->create())
        ->patch(route('admin.subscriptions.cancel', $subscription), ['immediately' => $immediately])
        ->assertRedirect();
})->with([
    'at period end' => [false, 'cancel'],
    'immediately' => [true, 'cancelNow'],
]);

test('admins can resume a subscription', function () {
    $team = Team::factory()->create();
    $subscription = subscribeTeamToPlan($team, Plan::factory()->create(), ['ends_at' => now()->addDays(3)]);
    $this->mock(StripeBillingService::class)
        ->shouldReceive('resume')
        ->once()
        ->with(Mockery::on(fn (Team $given): bool => $given->is($team)));

    $this->actingAs(User::factory()->admin()->create())
        ->patch(route('admin.subscriptions.resume', $subscription))
        ->assertRedirect();
});

test('admins can change the plan of a subscription', function () {
    $team = Team::factory()->create();
    $subscription = subscribeTeamToPlan($team, Plan::factory()->create());
    $target = Plan::factory()->create();
    $this->mock(StripeBillingService::class)
        ->shouldReceive('swap')
        ->once()
        ->with(Mockery::on(fn (Team $given): bool => $given->is($team)), Mockery::on(fn (Plan $given): bool => $given->is($target)));

    $this->actingAs(User::factory()->admin()->create())
        ->put(route('admin.subscriptions.plan.update', $subscription), ['plan_id' => $target->id])
        ->assertRedirect();
});

test('plan changes are validated', function (string $scenario) {
    $this->mock(StripeBillingService::class)->shouldNotReceive('swap');
    $current = Plan::factory()->create();
    $subscription = subscribeTeamToPlan(Team::factory()->create(), $current);

    $planId = match ($scenario) {
        'same plan' => $current->id,
        'inactive plan' => Plan::factory()->inactive()->create()->id,
        'free plan' => Plan::query()->where('is_default', true)->firstOrFail()->id,
        default => 99999,
    };

    $this->actingAs(User::factory()->admin()->create())
        ->put(route('admin.subscriptions.plan.update', $subscription), ['plan_id' => $planId])
        ->assertSessionHasErrors('plan_id');
})->with(['same plan', 'inactive plan', 'free plan', 'unknown plan']);
