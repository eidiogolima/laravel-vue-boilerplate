<?php

declare(strict_types=1);

use App\Modules\Integrations\Enums\Integration;
use App\Modules\Users\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('guests are redirected to the login page', function () {
    $this->get(route('admin.integrations.index'))->assertRedirect(route('login'));
});

test('regular users cannot see the integrations', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('admin.integrations.index'))
        ->assertForbidden();
});

test('admins can see every integration with its status, requirements and steps', function () {
    config([
        'cashier.key' => 'pk_test_value',
        'cashier.secret' => 'sk_test_secret_value',
        'cashier.webhook.secret' => 'whsec_secret_value',
        'services.google.client_id' => null,
        'services.google.client_secret' => null,
        'mail.default' => 'log',
    ]);

    $response = $this->actingAs(User::factory()->admin()->create())
        ->get(route('admin.integrations.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/integrations/Index')
            ->has('integrations.data', count(Integration::cases()))
            ->where('integrations.meta.total', count(Integration::cases()))
            ->where('integrations.data.0.value', 'stripe')
            ->where('integrations.data.0.status', 'incomplete')
            ->where('integrations.data.1.value', 'google')
            ->where('integrations.data.1.status', 'inactive')
            ->where('integrations.data.2.value', 'mail')
            ->where('integrations.data.2.status', 'inactive')
            ->has('integrations.data.0', fn (Assert $integration) => $integration
                ->hasAll(['value', 'name', 'description', 'status', 'requirements', 'activation_steps', 'deactivation_steps', 'documentation_url'])
                ->has('requirements', 4)
                ->has('requirements.0', fn (Assert $requirement) => $requirement
                    ->where('environment_variable', 'STRIPE_KEY')
                    ->where('is_met', true)
                    ->has('label'))));

    expect($response->getContent())
        ->not->toContain('sk_test_secret_value')
        ->not->toContain('whsec_secret_value')
        ->not->toContain('pk_test_value');
});

test('an integration is active once every requirement is met', function () {
    config(['services.google.client_id' => 'id', 'services.google.client_secret' => 'secret']);

    $this->actingAs(User::factory()->admin()->create())
        ->get(route('admin.integrations.index'))
        ->assertInertia(fn (Assert $page) => $page->where('integrations.data.1.status', 'active'));
});

test('the integrations page is paginated', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->get(route('admin.integrations.index', ['page' => 2]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('integrations.data', 0)
            ->where('integrations.meta.current_page', 2));

    $this->actingAs(User::factory()->admin()->create())
        ->get(route('admin.integrations.index', ['page' => 0]))
        ->assertSessionHasErrors('page');
});
