<?php

declare(strict_types=1);

use App\Actions\Teams\ListUserTeamsAction;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

it('paginates only the teams the user belongs to with their member count', function () {
    $user = User::factory()->create();
    Team::factory()->count(3)->create(['owner_id' => $user->id]);
    Team::factory()->create();

    $teams = app(ListUserTeamsAction::class)->handle($user, 2);

    expect($teams->total())->toBe(3)
        ->and($teams->items())->toHaveCount(2)
        ->and($teams->items()[0]->users_count)->toBe(1);
});
