<?php

namespace Database\Factories;

use App\Models\Tournament;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Tournament>
 */
class TournamentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'tournament_year' => (int) now()->format('Y'),
            'registration_opens_at' => now()->subMonth(),
            'registration_closes_at' => now()->addMonth(),
            'allow_late_registration' => false,
            'schedule_published_at' => null,
            'results_visible_until' => null,
        ];
    }

    /**
     * Indicate that the registration period is still open.
     */
    public function registrationOpen(): static
    {
        return $this->state(fn (array $attributes) => [
            'registration_opens_at' => now()->subDay(),
            'registration_closes_at' => now()->addMonth(),
        ]);
    }

    /**
     * Indicate that the registration period has ended.
     */
    public function registrationClosed(): static
    {
        return $this->state(fn (array $attributes) => [
            'registration_opens_at' => now()->subMonths(2),
            'registration_closes_at' => now()->subDay(),
        ]);
    }
}
