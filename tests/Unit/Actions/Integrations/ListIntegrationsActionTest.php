<?php

declare(strict_types=1);

use App\Modules\Integrations\Actions\ListIntegrationsAction;
use App\Modules\Integrations\Enums\Integration;
use Tests\TestCase;

pest()->extend(TestCase::class);

it('paginates the available integrations', function () {
    $firstPage = app(ListIntegrationsAction::class)->handle(1, 2);
    $secondPage = app(ListIntegrationsAction::class)->handle(2, 2);

    expect($firstPage->total())->toBe(count(Integration::cases()))
        ->and($firstPage->items())->toHaveCount(2)
        ->and($secondPage->items())->toHaveCount(count(Integration::cases()) - 2);
});
