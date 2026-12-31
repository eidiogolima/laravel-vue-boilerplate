<?php

declare(strict_types=1);

use App\Modules\Integrations\Actions\DescribeIntegrationAction;
use App\Modules\Integrations\Enums\Integration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

it('describes every integration with translated texts, requirements and steps', function (Integration $integration) {
    $description = app(DescribeIntegrationAction::class)->handle($integration);

    expect($description)->toHaveKeys(['value', 'name', 'description', 'status', 'requirements', 'activation_steps', 'deactivation_steps', 'documentation_url'])
        ->and($description['value'])->toBe($integration->value)
        ->and($description['name'])->not->toStartWith('messages.')
        ->and($description['activation_steps'])->not->toBeEmpty()
        ->and($description['deactivation_steps'])->not->toBeEmpty()
        ->and($description['documentation_url'])->toStartWith('https://');

    foreach ($description['requirements'] as $requirement) {
        expect($requirement['label'])->not->toStartWith('messages.');
    }
})->with(Integration::cases());

it('reports an active integration when everything is configured', function () {
    config(['services.google.client_id' => 'id', 'services.google.client_secret' => 'secret']);

    expect(app(DescribeIntegrationAction::class)->handle(Integration::Google)['status'])->toBe('active');
});

it('reports an inactive integration when nothing is configured', function () {
    config(['services.google.client_id' => null, 'services.google.client_secret' => null]);

    expect(app(DescribeIntegrationAction::class)->handle(Integration::Google)['status'])->toBe('inactive');
});
