<?php

declare(strict_types=1);

use App\Modules\Billing\Models\Plan;
use App\Modules\Integrations\Actions\ResolveIntegrationRequirementsAction;
use App\Modules\Integrations\Enums\Integration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

function requirementsMetBy(Integration $integration): array
{
    return collect(app(ResolveIntegrationRequirementsAction::class)->handle($integration))
        ->mapWithKeys(fn (array $requirement): array => [$requirement['label_key'] => $requirement['is_met']])
        ->all();
}

it('reports which stripe requirements are met', function () {
    config(['cashier.key' => 'pk_test', 'cashier.secret' => null, 'cashier.webhook.secret' => '']);

    expect(requirementsMetBy(Integration::Stripe))->toBe([
        'stripe_key' => true,
        'stripe_secret' => false,
        'stripe_webhook_secret' => false,
        'stripe_paid_plan' => false,
    ]);

    Plan::factory()->create();

    expect(requirementsMetBy(Integration::Stripe)['stripe_paid_plan'])->toBeTrue();
});

it('reports which google requirements are met', function () {
    config(['services.google.client_id' => 'id', 'services.google.client_secret' => null]);

    expect(requirementsMetBy(Integration::Google))->toBe([
        'google_client_id' => true,
        'google_client_secret' => false,
    ]);
});

it('treats the log and array mailers and the default sender as not configured', function (string $mailer) {
    config(['mail.default' => $mailer, 'mail.from.address' => 'hello@example.com']);

    expect(requirementsMetBy(Integration::Mail))->toBe([
        'mail_mailer' => false,
        'mail_sender' => false,
    ]);
})->with(['log', 'array']);

it('requires a non local host when the mailer is smtp', function (string $host, bool $expected) {
    config([
        'mail.default' => 'smtp',
        'mail.from.address' => 'no-reply@acme.test',
        'mail.mailers.smtp.host' => $host,
    ]);

    expect(requirementsMetBy(Integration::Mail))->toBe([
        'mail_mailer' => true,
        'mail_sender' => true,
        'mail_host' => $expected,
    ]);
})->with([
    'local ip' => ['127.0.0.1', false],
    'localhost' => ['localhost', false],
    'provider' => ['smtp.provider.test', true],
]);

it('does not require a host for api based mailers', function () {
    config(['mail.default' => 'resend', 'mail.from.address' => 'no-reply@acme.test']);

    expect(requirementsMetBy(Integration::Mail))->toBe(['mail_mailer' => true, 'mail_sender' => true]);
});
