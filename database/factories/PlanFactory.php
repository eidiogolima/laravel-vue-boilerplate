<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Modules\Billing\Models\Plan;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Plan>
 */
class PlanFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->word(),
            'description' => fake()->sentence(),
            'monthly_amount' => 2900,
            'member_limit' => 10,
            'stripe_product_id' => 'prod_'.Str::random(14),
            'stripe_price_id' => 'price_'.Str::random(14),
            'is_active' => true,
            'is_default' => false,
        ];
    }

    public function unlimited(): static
    {
        return $this->state(fn (): array => ['member_limit' => null]);
    }

    public function inactive(): static
    {
        return $this->state(fn (): array => ['is_active' => false]);
    }

    public function free(): static
    {
        return $this->state(fn (): array => [
            'monthly_amount' => 0,
            'stripe_product_id' => null,
            'stripe_price_id' => null,
        ]);
    }
}
