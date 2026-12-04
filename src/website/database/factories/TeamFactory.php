<?php

namespace Database\Factories;

use App\Models\SchoolRegistration;
use App\Models\Team;
use App\Models\TournamentCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Team>
 */
class TeamFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'school_registration_id' => SchoolRegistration::factory(),
            'tournament_category_id' => TournamentCategory::factory(),
            'name' => fake()->words(2, true).' '.fake()->unique()->numberBetween(1, 100000),
            'player_count' => fake()->numberBetween(8, 12),
        ];
    }
}
