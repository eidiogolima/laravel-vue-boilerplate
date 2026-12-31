<?php

declare(strict_types=1);

use App\Modules\EmailTemplates\Enums\EmailTemplate;
use App\Modules\EmailTemplates\Notifications\EmailTemplateTestNotification;
use App\Modules\Users\Models\User;
use Illuminate\Support\Facades\Notification;
use Inertia\Testing\AssertableInertia as Assert;

test('guests are redirected to the login page', function (string $method, string $routeName) {
    $this->{$method}(route($routeName, ['template' => 'team-invitation']))
        ->assertRedirect(route('login'));
})->with([
    ['get', 'admin.email-templates.index'],
    ['get', 'admin.email-templates.show'],
    ['get', 'admin.email-templates.preview'],
    ['post', 'admin.email-templates.test'],
]);

test('regular users cannot access email templates', function (string $method, string $routeName) {
    Notification::fake();

    $this->actingAs(User::factory()->create())
        ->{$method}(route($routeName, ['template' => 'team-invitation']))
        ->assertForbidden();

    Notification::assertNothingSent();
})->with([
    ['get', 'admin.email-templates.index'],
    ['get', 'admin.email-templates.show'],
    ['get', 'admin.email-templates.preview'],
    ['post', 'admin.email-templates.test'],
]);

test('admins can list email templates with pagination', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->get(route('admin.email-templates.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/email-templates/Index')
            ->has('templates.data', count(EmailTemplate::cases()))
            ->where('templates.meta.total', count(EmailTemplate::cases()))
            ->has('templates.data.0', fn (Assert $template) => $template
                ->hasAll(['value', 'name', 'description', 'subject'])));
});

test('admins can open a template', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('admin.email-templates.show', 'verify-email'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/email-templates/Show')
            ->where('template.value', 'verify-email')
            ->where('schemes', ['light', 'dark'])
            ->where('recipient', $admin->email));
});

test('unknown templates are not found', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->get(route('admin.email-templates.show', 'unknown'))
        ->assertNotFound();
});

test('admins can preview every template in both color schemes', function (EmailTemplate $template, string $scheme, string $forcedMedia) {
    $response = $this->actingAs(User::factory()->admin()->create())
        ->get(route('admin.email-templates.preview', ['template' => $template->value, 'scheme' => $scheme]))
        ->assertOk()
        ->assertHeader('Content-Type', 'text/html; charset=UTF-8')
        ->assertHeader('Content-Security-Policy');

    expect($response->getContent())->toContain($forcedMedia);
})->with(function () {
    foreach (EmailTemplate::cases() as $template) {
        yield "{$template->value} dark" => [$template, 'dark', '@media all'];
        yield "{$template->value} light" => [$template, 'light', '@media not all'];
    }
});

test('only the preview can be embedded in a frame, and only by the same origin', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('admin.email-templates.preview', 'team-invitation'))
        ->assertHeader('X-Frame-Options', 'SAMEORIGIN');

    expect($this->actingAs($admin)->get(route('admin.email-templates.preview', 'team-invitation'))->headers->get('Content-Security-Policy'))
        ->toContain("frame-ancestors 'self'");

    $this->actingAs($admin)
        ->get(route('admin.email-templates.show', 'team-invitation'))
        ->assertHeader('X-Frame-Options', 'DENY');
});

test('the preview defaults to the light scheme and validates it', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('admin.email-templates.preview', 'team-invitation'))
        ->assertOk()
        ->assertSee('@media not all', false);

    $this->actingAs($admin)
        ->get(route('admin.email-templates.preview', ['template' => 'team-invitation', 'scheme' => 'sepia']))
        ->assertSessionHasErrors('scheme');
});

test('admins can send a test email to themselves', function () {
    Notification::fake();
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->post(route('admin.email-templates.test', 'reset-password'))
        ->assertRedirect();

    Notification::assertSentTo($admin, EmailTemplateTestNotification::class);
});
