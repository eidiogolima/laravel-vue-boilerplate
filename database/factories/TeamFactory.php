<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Modules\Teams\Enums\TeamRole;
use App\Modules\Teams\Models\Team;
use App\Modules\Users\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Team>
 */
class TeamFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->company(),
            'owner_id' => User::factory(),
        ];
    }

    public function configure(): static
    {
        return $this->afterCreating(function (Team $team): void {
            $team->users()->syncWithoutDetaching([
                $team->owner_id => ['role' => TeamRole::Owner->value],
            ]);
        });
    }
}
