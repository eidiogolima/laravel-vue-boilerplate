<?php

declare(strict_types=1);

use App\Actions\Plans\ResolveDefaultPlanAction;
use App\Models\Plan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

it('returns the default plan', function () {
    Plan::factory()->create();

    expect(app(ResolveDefaultPlanAction::class)->handle()->is_default)->toBeTrue();
});
