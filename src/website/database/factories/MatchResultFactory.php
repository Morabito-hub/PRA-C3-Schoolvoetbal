<?php

namespace Database\Factories;

use App\Models\MatchResult;
use App\Models\TournamentMatch;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MatchResult>
 */
class MatchResultFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'match_id' => TournamentMatch::factory(),
            'home_score' => fake()->numberBetween(0, 5),
            'away_score' => fake()->numberBetween(0, 5),
            'no_show_team_id' => null,
            'recorded_by_user_id' => User::factory(),
            'recorded_at' => now(),
        ];
    }
}
