<?php

namespace Database\Factories;

use App\Models\Pool;
use App\Models\Team;
use App\Models\TournamentCategory;
use App\Models\TournamentDate;
use App\Models\TournamentMatch;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TournamentMatch>
 */
class TournamentMatchFactory extends Factory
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
            'pool_id' => Pool::factory(),
            'tournament_date_id' => TournamentDate::factory(),
            'home_team_id' => Team::factory(),
            'away_team_id' => Team::factory(),
            'starts_at' => now()->addHour(),
            'field_name' => 'Veld 1',
            'published_at' => null,
        ];
    }
}
