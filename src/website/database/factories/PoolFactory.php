<?php

namespace Database\Factories;

use App\Models\Pool;
use App\Models\TournamentCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pool>
 */
class PoolFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tournament_category_id' => TournamentCategory::factory(),
            'name' => 'Poule '.fake()->unique()->numberBetween(1, 100000),
            'published_at' => null,
        ];
    }
}
