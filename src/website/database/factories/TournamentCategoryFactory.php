<?php

namespace Database\Factories;

use App\Models\Tournament;
use App\Models\TournamentCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TournamentCategory>
 */
class TournamentCategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tournament_id' => Tournament::factory(),
            'name' => 'Categorie '.fake()->unique()->numberBetween(1, 100000),
            'players_per_side' => fake()->numberBetween(4, 11),
            'field_size' => fake()->randomElement(['half', 'full']),
        ];
    }
}
