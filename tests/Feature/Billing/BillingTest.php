<?php

declare(strict_types=1);

use App\Modules\Billing\Models\Plan;
use App\Modules\Billing\Services\StripeBillingService;
use App\Modules\Teams\Actions\AddTeamMemberAction;
use App\Modules\Teams\Enums\TeamRole;
use App\Modules\Teams\Models\Team;
use App\Modules\Teams\Models\TeamInvitation;
use App\Modules\Users\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Notification;
use Inertia\Testing\AssertableInertia as Assert;
use Laravel\Cashier\Invoice;
use Stripe\Invoice as StripeInvoice;

function fakeInvoice(int $number): Invoice
{
    $invoice = Mockery::mock(Invoice::class);
    $invoice->shouldReceive('asStripeInvoice')->andReturn(StripeInvoice::constructFrom([
        'id' => "in_{$number}",
        'number' => sprintf('INV-%04d', $number),
        'status' => 'paid',
        'hosted_invoice_url' => "https://invoice.test/{$number}",
    ]));
    $invoice->shouldReceive('date')->andReturn(now());
    $invoice->shouldReceive('total')->andReturn('R$ 29,00');
    $invoice->shouldReceive('isPaid')->andReturn(true);

    return $invoice;
}

function teamWithRole(TeamRole $role): array
{
    $team = Team::factory()->create();
    $user = User::factory()->create();
    app(AddTeamMemberAction::class)->handle($team, $user, $role);

    return [$team, $user];
}

test('guests are redirected to the login page', function (string $method, string $routeName) {
    $team = Team::factory()->create();

    $this->{$method}(route($routeName, $team))->assertRedirect(route('login'));
})->with([
    ['get', 'teams.billing.show'],
    ['post', 'teams.billing.checkout'],
    ['post', 'teams.billing.portal'],
    ['put', 'teams.billing.plan.update'],
    ['delete', 'teams.billing.subscription.destroy'],
    ['post', 'teams.billing.subscription.resume'],
]);

test('only owners can manage billing', function (TeamRole $role, string $method, string $routeName) {
    $this->mock(StripeBillingService::class)->shouldNotReceive('checkoutUrl', 'portalUrl', 'swap', 'cancel', 'resume');
    [$team, $user] = teamWithRole($role);

    $this->actingAs($user)
        ->{$method}(route($routeName, $team), ['plan_id' => 1])
        ->assertForbidden();
})->with([TeamRole::Admin, TeamRole::Member])->with([
    ['post', 'teams.billing.checkout'],
    ['post', 'teams.billing.portal'],
    ['put', 'teams.billing.plan.update'],
    ['delete', 'teams.billing.subscription.destroy'],
    ['post', 'teams.billing.subscription.resume'],
]);

test('members cannot view billing but owners and admins can', function (TeamRole $role, bool $allowed) {
    $this->mock(StripeBillingService::class)->shouldReceive('invoices')->andReturn(new Collection);
    [$team, $user] = teamWithRole($role);

    $response = $this->actingAs($user)->get(route('teams.billing.show', $team));

    $allowed ? $response->assertOk() : $response->assertForbidden();
})->with([
    [TeamRole::Admin, true],
    [TeamRole::Member, false],
]);

test('the billing page shows the plan, the subscription and paginated invoices', function () {
    $team = Team::factory()->create();
    $pro = Plan::factory()->create(['name' => 'Pro']);
    Plan::factory()->inactive()->create(['name' => 'Hidden']);
    subscribeTeamToPlan($team, $pro, ['trial_ends_at' => now()->addDays(5)]);
    $this->mock(StripeBillingService::class)
        ->shouldReceive('invoices')
        ->andReturn(new Collection(array_map(fn (int $number): Invoice => fakeInvoice($number), range(1, 12))));

    $this->actingAs($team->owner)
        ->get(route('teams.billing.show', $team))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('billing/Show')
            ->where('currentPlan.id', $pro->id)
            ->where('canManageBilling', true)
            ->where('subscription.on_trial', true)
            ->where('subscription.on_grace_period', false)
            ->has('plans.data', 2)
            ->has('plans.data.0', fn (Assert $plan) => $plan->hasAll(['id', 'name', 'description', 'monthly_amount', 'member_limit', 'is_paid', 'is_active', 'is_default', 'created_at', 'can_be_deleted']))
            ->where('invoices.meta.total', 12)
            ->where('invoices.meta.per_page', 10)
            ->has('invoices.data', 10)
            ->has('invoices.data.0', fn (Assert $invoice) => $invoice
                ->where('id', 'in_1')
                ->where('number', 'INV-0001')
                ->where('total', 'R$ 29,00')
                ->where('status', 'paid')
                ->where('is_paid', true)
                ->where('url', 'https://invoice.test/1')
                ->has('date')));
});

test('the billing page shows the free plan for teams without a subscription', function () {
    $team = Team::factory()->create();
    $this->mock(StripeBillingService::class)->shouldReceive('invoices')->andReturn(new Collection);

    $this->actingAs($team->owner)
        ->get(route('teams.billing.show', $team))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('currentPlan.is_default', true)
            ->where('subscription', null)
            ->where('hasStripeCustomer', false)
            ->where('invoices.meta.total', 0));
});

test('owners are sent to stripe checkout to subscribe', function () {
    $team = Team::factory()->create();
    $plan = Plan::factory()->create();
    $this->mock(StripeBillingService::class)
        ->shouldReceive('checkoutUrl')
        ->once()
        ->with(Mockery::on(fn (Team $given): bool => $given->is($team)), Mockery::on(fn (Plan $given): bool => $given->is($plan)), Mockery::any(), Mockery::any())
        ->andReturn('https://checkout.test/session');

    $this->actingAs($team->owner)
        ->post(route('teams.billing.checkout', $team), ['plan_id' => $plan->id])
        ->assertRedirect('https://checkout.test/session');
});

test('checkout validates the plan and rejects teams that already subscribed', function (string $scenario) {
    $this->mock(StripeBillingService::class)->shouldNotReceive('checkoutUrl');
    $team = Team::factory()->create();
    $plan = match ($scenario) {
        'free plan' => Plan::query()->where('is_default', true)->firstOrFail(),
        'inactive plan' => Plan::factory()->inactive()->create(),
        'unknown plan' => new Plan(['id' => 9999]),
        'plan too small' => Plan::factory()->create(['member_limit' => 1]),
        default => Plan::factory()->create(),
    };

    if ($scenario === 'plan too small') {
        app(AddTeamMemberAction::class)->handle($team, User::factory()->create(), TeamRole::Member);
    }

    if ($scenario === 'already subscribed') {
        subscribeTeamToPlan($team, Plan::factory()->create());
    }

    $this->actingAs($team->owner)
        ->post(route('teams.billing.checkout', $team), ['plan_id' => $plan->id])
        ->assertSessionHasErrors('plan_id');
})->with(['free plan', 'inactive plan', 'unknown plan', 'plan too small', 'already subscribed']);

test('owners can open the billing portal', function () {
    $team = Team::factory()->create();
    $this->mock(StripeBillingService::class)
        ->shouldReceive('portalUrl')
        ->once()
        ->andReturn('https://portal.test/session');

    $this->actingAs($team->owner)
        ->post(route('teams.billing.portal', $team))
        ->assertRedirect('https://portal.test/session');
});

test('owners can change the plan of an active subscription', function () {
    $team = Team::factory()->create();
    subscribeTeamToPlan($team, Plan::factory()->create());
    $business = Plan::factory()->unlimited()->create();
    $this->mock(StripeBillingService::class)
        ->shouldReceive('swap')
        ->once()
        ->with(Mockery::on(fn (Team $given): bool => $given->is($team)), Mockery::on(fn (Plan $given): bool => $given->is($business)));

    $this->actingAs($team->owner)
        ->put(route('teams.billing.plan.update', $team), ['plan_id' => $business->id])
        ->assertRedirect();
});

test('plan changes are rejected without a subscription, to the same plan or when the team has too many members', function (string $scenario) {
    $this->mock(StripeBillingService::class)->shouldNotReceive('swap');
    $team = Team::factory()->create();
    $current = Plan::factory()->create();
    $target = Plan::factory()->create(['member_limit' => 2]);

    if ($scenario !== 'no subscription') {
        subscribeTeamToPlan($team, $current);
    }

    if ($scenario === 'too many members') {
        foreach (range(1, 2) as $ignored) {
            app(AddTeamMemberAction::class)->handle($team, User::factory()->create(), TeamRole::Member);
        }
    }

    $this->actingAs($team->owner)
        ->put(route('teams.billing.plan.update', $team), ['plan_id' => $scenario === 'same plan' ? $current->id : $target->id])
        ->assertSessionHasErrors('plan_id');
})->with(['no subscription', 'same plan', 'too many members']);

test('owners can cancel and resume a subscription', function () {
    $team = Team::factory()->create();
    $service = $this->mock(StripeBillingService::class);
    $service->shouldReceive('cancel')->once();
    $service->shouldReceive('resume')->once();

    $this->actingAs($team->owner)->delete(route('teams.billing.subscription.destroy', $team))->assertRedirect();
    $this->actingAs($team->owner)->post(route('teams.billing.subscription.resume', $team))->assertRedirect();
});

test('invitations are blocked once the plan member limit is reached', function () {
    $team = Team::factory()->create();
    foreach (range(1, 2) as $ignored) {
        app(AddTeamMemberAction::class)->handle($team, User::factory()->create(), TeamRole::Member);
    }

    $this->actingAs($team->owner)
        ->post(route('teams.invitations.store', $team), ['email' => 'guest@example.com', 'role' => 'member'])
        ->assertSessionHasErrors('email');

    expect(TeamInvitation::query()->count())->toBe(0);
});

test('invitations are allowed on a plan with more room', function () {
    Notification::fake();
    $team = Team::factory()->create();
    subscribeTeamToPlan($team, Plan::factory()->create(['member_limit' => 10]));
    foreach (range(1, 4) as $ignored) {
        app(AddTeamMemberAction::class)->handle($team, User::factory()->create(), TeamRole::Member);
    }

    $this->actingAs($team->owner)
        ->post(route('teams.invitations.store', $team), ['email' => 'guest@example.com', 'role' => 'member'])
        ->assertRedirect();

    expect(TeamInvitation::query()->count())->toBe(1);
});

test('the stripe webhook is exempt from csrf and requires a valid signature', function () {
    $this->post('/stripe/webhook', ['type' => 'invoice.payment_failed'])
        ->assertStatus(403);
});
