<?php

declare(strict_types=1);

use App\Modules\Integrations\Actions\ResolveIntegrationStatusAction;
use App\Modules\Integrations\Enums\IntegrationStatus;
use Tests\TestCase;

pest()->extend(TestCase::class);

function requirement(?string $environmentVariable, bool $isMet): array
{
    return ['label_key' => 'any', 'environment_variable' => $environmentVariable, 'is_met' => $isMet];
}

it('resolves the status from the requirements', function (array $requirements, IntegrationStatus $expected) {
    expect(app(ResolveIntegrationStatusAction::class)->handle($requirements))->toBe($expected);
})->with([
    'all met' => [[requirement('A', true), requirement(null, true)], IntegrationStatus::Active],
    'some environment met' => [[requirement('A', true), requirement('B', false)], IntegrationStatus::Incomplete],
    'only the extra check is met' => [[requirement('A', false), requirement(null, true)], IntegrationStatus::Inactive],
    'nothing met' => [[requirement('A', false), requirement('B', false)], IntegrationStatus::Inactive],
    'all environment met but extra check missing' => [[requirement('A', true), requirement(null, false)], IntegrationStatus::Incomplete],
]);
