<?php

declare(strict_types=1);

use App\Modules\Billing\Actions\Plans\ListPlansAction;
use App\Modules\Billing\Models\Plan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

it('paginates the plans ordered by price', function () {
    Plan::factory()->create(['monthly_amount' => 9900]);
    Plan::factory()->create(['monthly_amount' => 2900]);

    $plans = app(ListPlansAction::class)->handle(perPage: 2);

    expect($plans->total())->toBe(3)
        ->and($plans->items())->toHaveCount(2)
        ->and($plans->items()[0]->monthly_amount)->toBe(0)
        ->and($plans->items()[1]->monthly_amount)->toBe(2900);
});

it('can list only the active plans', function () {
    Plan::factory()->inactive()->create();

    expect(app(ListPlansAction::class)->handle(onlyActive: true)->total())->toBe(1);
});
