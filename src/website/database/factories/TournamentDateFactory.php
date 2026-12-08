<?php

namespace Database\Factories;

use App\Models\Tournament;
use App\Models\TournamentDate;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TournamentDate>
 */
class TournamentDateFactory extends Factory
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
            'date' => fake()->unique()->dateTimeBetween('+1 week', '+1 month')->format('Y-m-d'),
        ];
    }
}
