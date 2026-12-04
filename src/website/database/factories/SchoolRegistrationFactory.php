<?php

namespace Database\Factories;

use App\Models\School;
use App\Models\SchoolRegistration;
use App\Models\Tournament;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SchoolRegistration>
 */
class SchoolRegistrationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'school_id' => School::factory(),
            'tournament_id' => Tournament::factory(),
            'status' => 'submitted',
            'registered_at' => now(),
            'contact_name' => fake()->name(),
            'contact_email' => fake()->safeEmail(),
            'contact_phone' => fake()->phoneNumber(),
            'referee_name' => null,
            'referee_contact' => null,
        ];
    }
}
