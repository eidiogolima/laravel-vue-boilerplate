<?php

declare(strict_types=1);

use App\Modules\Billing\Models\Plan;
use App\Modules\Billing\Services\StripeBillingService;
use App\Modules\Teams\Models\Team;
use App\Modules\Users\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('guests are redirected to the login page', function (string $method, string $routeName) {
    $this->{$method}(route($routeName, ['plan' => Plan::factory()->create()]))
        ->assertRedirect(route('login'));
})->with([
    ['get', 'admin.plans.index'],
    ['get', 'admin.plans.create'],
    ['post', 'admin.plans.store'],
    ['get', 'admin.plans.edit'],
    ['put', 'admin.plans.update'],
    ['delete', 'admin.plans.destroy'],
    ['patch', 'admin.plans.default'],
]);

test('regular users cannot manage plans', function (string $method, string $routeName) {
    $this->mock(StripeBillingService::class)->shouldNotReceive('createProductWithPrice', 'updateProduct', 'archiveProduct');
    $plan = Plan::factory()->create();

    $this->actingAs(User::factory()->create())
        ->{$method}(route($routeName, ['plan' => $plan]))
        ->assertForbidden();

    expect($plan->fresh()->name)->toBe($plan->name);
})->with([
    ['get', 'admin.plans.index'],
    ['get', 'admin.plans.create'],
    ['post', 'admin.plans.store'],
    ['get', 'admin.plans.edit'],
    ['put', 'admin.plans.update'],
    ['delete', 'admin.plans.destroy'],
    ['patch', 'admin.plans.default'],
]);

test('admins can list plans with pagination', function () {
    Plan::factory()->count(16)->create();

    $this->actingAs(User::factory()->admin()->create())
        ->get(route('admin.plans.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/plans/Index')
            ->has('plans.data', 15)
            ->where('plans.meta.total', 17)
            ->has('plans.data.0', fn (Assert $plan) => $plan
                ->hasAll(['id', 'name', 'description', 'monthly_amount', 'member_limit', 'is_paid', 'is_active', 'is_default', 'created_at', 'can_be_deleted'])
                ->missing('stripe_price_id')));
});

test('admins can open the create form', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->get(route('admin.plans.create'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('admin/plans/Create'));
});

test('admins can create a paid plan, stored in cents and created in stripe', function () {
    $this->mock(StripeBillingService::class)
        ->shouldReceive('createProductWithPrice')
        ->once()
        ->andReturn(['product_id' => 'prod_1', 'price_id' => 'price_1']);

    $this->actingAs(User::factory()->admin()->create())
        ->post(route('admin.plans.store'), [
            'name' => '  Pro  ',
            'description' => 'For teams',
            'monthly_amount' => '29.90',
            'member_limit' => '10',
            'is_active' => '1',
        ])
        ->assertRedirect(route('admin.plans.index'));

    expect(Plan::query()->where('name', 'Pro')->firstOrFail())
        ->monthly_amount->toBe(2990)
        ->member_limit->toBe(10)
        ->stripe_price_id->toBe('price_1')
        ->is_active->toBeTrue();
});

test('admins can create a free plan with unlimited members', function () {
    $this->mock(StripeBillingService::class)->shouldNotReceive('createProductWithPrice');

    $this->actingAs(User::factory()->admin()->create())
        ->post(route('admin.plans.store'), ['name' => 'Community', 'monthly_amount' => '0', 'member_limit' => '', 'is_active' => '0'])
        ->assertRedirect(route('admin.plans.index'));

    expect(Plan::query()->where('name', 'Community')->firstOrFail())
        ->monthly_amount->toBe(0)
        ->member_limit->toBeNull()
        ->stripe_product_id->toBeNull()
        ->is_active->toBeFalse();
});

test('plan creation is validated', function (array $payload, string $field) {
    $this->mock(StripeBillingService::class)->shouldNotReceive('createProductWithPrice');

    $this->actingAs(User::factory()->admin()->create())
        ->post(route('admin.plans.store'), ['name' => 'Pro', 'monthly_amount' => '10', ...$payload])
        ->assertSessionHasErrors($field);
})->with([
    'missing name' => [['name' => ''], 'name'],
    'long name' => [['name' => str_repeat('a', 256)], 'name'],
    'missing price' => [['monthly_amount' => ''], 'monthly_amount'],
    'negative price' => [['monthly_amount' => '-1'], 'monthly_amount'],
    'too many decimals' => [['monthly_amount' => '1.999'], 'monthly_amount'],
    'zero limit' => [['member_limit' => '0'], 'member_limit'],
    'text limit' => [['member_limit' => 'many'], 'member_limit'],
]);

test('admins can open the edit form with the subscribers count', function () {
    $plan = Plan::factory()->create();
    subscribeTeamToPlan(Team::factory()->create(), $plan);

    $this->actingAs(User::factory()->admin()->create())
        ->get(route('admin.plans.edit', $plan))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/plans/Edit')
            ->where('plan.id', $plan->id)
            ->where('subscribersCount', 1));
});

test('admins can update a paid plan and replace its stripe price', function () {
    $plan = Plan::factory()->create(['monthly_amount' => 2900]);
    $service = $this->mock(StripeBillingService::class);
    $service->shouldReceive('updateProduct')->once();
    $service->shouldReceive('replacePrice')->once()->andReturn('price_new');

    $this->actingAs(User::factory()->admin()->create())
        ->put(route('admin.plans.update', $plan), ['name' => 'Pro Plus', 'description' => '', 'monthly_amount' => '49.00', 'member_limit' => '', 'is_active' => '1'])
        ->assertRedirect(route('admin.plans.index'));

    expect($plan->fresh())
        ->name->toBe('Pro Plus')
        ->description->toBeNull()
        ->monthly_amount->toBe(4900)
        ->member_limit->toBeNull()
        ->stripe_price_id->toBe('price_new');
});

test('free plans keep a zero price and the default plan stays active', function () {
    $plan = Plan::query()->where('is_default', true)->firstOrFail();
    $this->mock(StripeBillingService::class)->shouldNotReceive('updateProduct', 'replacePrice');

    $this->actingAs(User::factory()->admin()->create())
        ->put(route('admin.plans.update', $plan), ['name' => 'Starter', 'monthly_amount' => '99', 'member_limit' => '5', 'is_active' => '1'])
        ->assertRedirect(route('admin.plans.index'));

    expect($plan->fresh())->name->toBe('Starter')->monthly_amount->toBe(0)->is_active->toBeTrue();

    $this->actingAs(User::factory()->admin()->create())
        ->put(route('admin.plans.update', $plan), ['name' => 'Starter', 'monthly_amount' => '0', 'is_active' => '0'])
        ->assertSessionHasErrors('is_active');
});

test('paid plans require a price above zero when updated', function () {
    $plan = Plan::factory()->create();

    $this->actingAs(User::factory()->admin()->create())
        ->put(route('admin.plans.update', $plan), ['name' => 'Pro', 'monthly_amount' => '0', 'is_active' => '1'])
        ->assertSessionHasErrors('monthly_amount');
});

test('admins can set another free plan as the default one', function () {
    $free = Plan::factory()->free()->create();

    $this->actingAs(User::factory()->admin()->create())
        ->patch(route('admin.plans.default', $free))
        ->assertRedirect();

    expect($free->fresh()->is_default)->toBeTrue()
        ->and(Plan::query()->where('is_default', true)->count())->toBe(1);
});

test('paid plans cannot be the default one', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->patch(route('admin.plans.default', Plan::factory()->create()))
        ->assertForbidden();
});

test('admins can delete a plan without subscribers', function () {
    $plan = Plan::factory()->create();
    $this->mock(StripeBillingService::class)->shouldReceive('archiveProduct')->once();

    $this->actingAs(User::factory()->admin()->create())
        ->delete(route('admin.plans.destroy', $plan))
        ->assertRedirect(route('admin.plans.index'));

    expect(Plan::query()->whereKey($plan->id)->exists())->toBeFalse();
});

test('plans with subscribers and the default plan cannot be deleted', function () {
    $this->mock(StripeBillingService::class)->shouldNotReceive('archiveProduct');
    $admin = User::factory()->admin()->create();
    $subscribed = Plan::factory()->create();
    subscribeTeamToPlan(Team::factory()->create(), $subscribed);
    $default = Plan::query()->where('is_default', true)->firstOrFail();

    $this->actingAs($admin)->delete(route('admin.plans.destroy', $subscribed))->assertSessionHasErrors('plan');
    $this->actingAs($admin)->delete(route('admin.plans.destroy', $default))->assertForbidden();

    expect(Plan::query()->whereKey([$subscribed->id, $default->id])->count())->toBe(2);
});
