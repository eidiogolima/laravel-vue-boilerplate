<?php

declare(strict_types=1);

use App\Modules\Billing\Actions\Plans\SetDefaultPlanAction;
use App\Modules\Billing\Models\Plan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

it('makes the plan the only default one and activates it', function () {
    $newDefault = Plan::factory()->free()->inactive()->create();

    app(SetDefaultPlanAction::class)->handle($newDefault);

    expect($newDefault->fresh())->is_default->toBeTrue()->is_active->toBeTrue()
        ->and(Plan::query()->where('is_default', true)->count())->toBe(1);
});
