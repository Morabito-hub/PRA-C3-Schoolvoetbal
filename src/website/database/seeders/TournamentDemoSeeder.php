<?php

namespace Database\Seeders;

use App\Models\School;
use App\Models\SchoolRegistration;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\TournamentCategory;
use App\Models\TournamentDate;
use App\Models\User;
use App\Services\PoolGenerator;
use App\Services\ScheduleGenerator;
use Illuminate\Database\Seeder;

class TournamentDemoSeeder extends Seeder
{
    /**
     * Seed a demo tournament with schools, teams, pools, and a schedule.
     */
    public function run(): void
    {
        $tournament = Tournament::firstOrCreate(
            ['name' => 'Schoolvoetbaltoernooi 2026'],
            [
                'tournament_year' => 2026,
                'registration_opens_at' => now()->subMonths(2),
                'registration_closes_at' => now()->subWeek(),
                'allow_late_registration' => false,
                'schedule_published_at' => null,
                'results_visible_until' => null,
            ],
        );

        $categories = collect([
            'Groep 3-4' => ['players_per_side' => 4, 'field_size' => 'half'],
            'Groep 5-6' => ['players_per_side' => 5, 'field_size' => 'half'],
            'Groep 7-8' => ['players_per_side' => 7, 'field_size' => 'full'],
            '1e klas' => ['players_per_side' => 11, 'field_size' => 'full'],
        ])->mapWithKeys(function (array $attributes, string $name) use ($tournament): array {
            $category = TournamentCategory::firstOrCreate(
                ['tournament_id' => $tournament->id, 'name' => $name],
                $attributes,
            );

            return [$name => $category];
        });

        $dates = collect([
            now()->addWeek()->startOfDay(),
            now()->addWeeks(2)->startOfDay(),
            now()->addWeeks(3)->startOfDay(),
        ])->map(fn ($date) => TournamentDate::firstOrCreate([
            'tournament_id' => $tournament->id,
            'date' => $date->toDateString(),
        ]));

        $categories['Groep 3-4']->dates()->sync([
            $dates[0]->id => ['is_confirmed' => true],
            $dates[1]->id => ['is_confirmed' => true],
        ]);

        $categories['Groep 5-6']->dates()->sync([
            $dates[0]->id => ['is_confirmed' => true],
            $dates[1]->id => ['is_confirmed' => false],
        ]);

        $categories['Groep 7-8']->dates()->sync([
            $dates[1]->id => ['is_confirmed' => true],
            $dates[2]->id => ['is_confirmed' => true],
        ]);

        $categories['1e klas']->dates()->sync([
            $dates[2]->id => ['is_confirmed' => false],
        ]);

        $schools = collect([
            'Basisschool De Regenboog',
            'Basisschool Het Kompas',
            'Basisschool De Zonnebloem',
            'Basisschool De Vlinder',
            'Basisschool De Ster',
            'Basisschool De Horizon',
        ])->mapWithKeys(function (string $name, int $index): array {
            $user = User::firstOrCreate(
                ['email' => 'school'.($index + 1).'@example.com'],
                ['name' => 'Contact '.$name, 'password' => 'password'],
            );

            $user->forceFill(['email_verified_at' => now()])->save();

            $school = School::firstOrCreate(
                ['user_id' => $user->id],
                ['name' => $name],
            );

            return [$name => $school];
        });

        $teamsByCategory = [
            'Groep 3-4' => [0, 1, 2, 3],
            'Groep 5-6' => [0, 1, 2, 3],
            'Groep 7-8' => [2, 3, 4],
            '1e klas' => [4, 5],
        ];

        foreach ($teamsByCategory as $categoryName => $schoolIndexes) {
            $category = $categories[$categoryName];

            foreach ($schoolIndexes as $schoolIndex) {
                $school = $schools->values()[$schoolIndex];

                $registration = SchoolRegistration::firstOrCreate(
                    ['school_id' => $school->id, 'tournament_id' => $tournament->id],
                    [
                        'status' => 'submitted',
                        'registered_at' => now()->subWeeks(2),
                        'contact_name' => 'Contact '.$school->name,
                        'contact_email' => 'school'.($schoolIndex + 1).'@example.com',
                        'contact_phone' => '06-'.fake()->numerify('########'),
                    ],
                );

                foreach ([1, 2] as $teamNumber) {
                    Team::firstOrCreate(
                        [
                            'school_registration_id' => $registration->id,
                            'tournament_category_id' => $category->id,
                            'name' => 'Team '.$teamNumber,
                        ],
                        [
                            'player_count' => fake()->numberBetween(8, 12),
                        ],
                    );
                }
            }
        }

        if (! $tournament->matches()->exists()) {
            if (! $tournament->categories()->whereHas('pools')->exists()) {
                app(PoolGenerator::class)->generateForTournament($tournament);
            }

            app(ScheduleGenerator::class)->generateForTournament($tournament);
        }
    }
}
