<?php

use App\Models\MatchResult;
use App\Models\Pool;
use App\Models\School;
use App\Models\SchoolRegistration;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\TournamentCategory;
use App\Models\TournamentDate;
use App\Models\TournamentMatch;
use App\Models\User;
use Illuminate\Support\Collection;

/**
 * @param  array<int, string>  $teamNames
 * @return array{0: Tournament, 1: TournamentCategory, 2: Pool, 3: Collection<int, Team>, 4: TournamentDate}
 */
function makeStandingsTournament(array $teamNames = ['Team A', 'Team B'], bool $poolPublished = true): array
{
    $tournament = Tournament::factory()->registrationClosed()->create(['name' => 'Schoolvoetbal 2026']);
    $category = TournamentCategory::factory()->for($tournament)->create(['name' => 'Groep 5-6']);
    $pool = Pool::factory()->for($category)->create([
        'name' => 'Poule A',
        'published_at' => $poolPublished ? now() : null,
    ]);
    $date = TournamentDate::factory()->for($tournament)->create();

    $teams = collect($teamNames)->map(function (string $name, int $index) use ($tournament, $category): Team {
        $school = School::factory()->create(['name' => 'School '.($index + 1)]);
        $registration = SchoolRegistration::factory()->for($school)->for($tournament)->create([
            'contact_name' => 'Contact '.($index + 1),
            'contact_email' => 'contact'.($index + 1).'@example.com',
            'contact_phone' => '06-0000000'.($index + 1),
        ]);

        return Team::factory()
            ->for($registration, 'schoolRegistration')
            ->for($category, 'tournamentCategory')
            ->create(['name' => $name]);
    });

    $pool->teams()->attach($teams->pluck('id'));

    return [$tournament, $category, $pool, $teams, $date];
}

function makeStandingsMatch(
    TournamentCategory $category,
    Pool $pool,
    TournamentDate $date,
    Team $home,
    Team $away,
): TournamentMatch {
    return TournamentMatch::factory()
        ->for($category, 'tournamentCategory')
        ->for($pool)
        ->for($date, 'tournamentDate')
        ->create([
            'home_team_id' => $home->id,
            'away_team_id' => $away->id,
            'published_at' => now(),
        ]);
}

test('guests can view the standings overview', function () {
    Tournament::factory()->create(['name' => 'Schoolvoetbal 2026']);

    $this->get(route('standings.index'))
        ->assertOk()
        ->assertSee('Standen en eindrangschikking')
        ->assertSee('Schoolvoetbal 2026');
});

test('guests can view the standings of a tournament', function () {
    [$tournament] = makeStandingsTournament(['Team A', 'Team B']);

    $this->get(route('standings.show', $tournament))
        ->assertOk()
        ->assertSee('Poule A')
        ->assertSee('Team A')
        ->assertSee('Team B');
});

test('unpublished pools are not shown on the public standings page', function () {
    [$tournament] = makeStandingsTournament(['Team A', 'Team B'], false);

    $this->get(route('standings.show', $tournament))
        ->assertOk()
        ->assertDontSee('Poule A')
        ->assertDontSee('Team A');
});

test('standings and results update after an admin enters a score', function () {
    $admin = User::factory()->admin()->create();
    [$tournament, $category, $pool, $teams, $date] = makeStandingsTournament(['Team A', 'Team B']);
    $match = makeStandingsMatch($category, $pool, $date, $teams[0], $teams[1]);

    $this->actingAs($admin)->post(route('admin.results.store', [$tournament, $match]), [
        'home_score' => 3,
        'away_score' => 1,
    ]);

    $this->get(route('standings.show', $tournament))
        ->assertOk()
        ->assertSee('3 – 1')
        ->assertSee('Eindstand')
        ->assertSee('1e Team A');
});

test('the final ranking clearly shows the top three teams once all results are in', function () {
    [$tournament, $category, $pool, $teams, $date] = makeStandingsTournament(['Team A', 'Team B', 'Team C']);

    $matchAB = makeStandingsMatch($category, $pool, $date, $teams[0], $teams[1]);
    $matchAC = makeStandingsMatch($category, $pool, $date, $teams[0], $teams[2]);
    $matchBC = makeStandingsMatch($category, $pool, $date, $teams[1], $teams[2]);

    MatchResult::factory()->for($matchAB, 'match')->create(['home_score' => 2, 'away_score' => 0]);
    MatchResult::factory()->for($matchAC, 'match')->create(['home_score' => 1, 'away_score' => 0]);
    MatchResult::factory()->for($matchBC, 'match')->create(['home_score' => 1, 'away_score' => 0]);

    $this->get(route('standings.show', $tournament))
        ->assertOk()
        ->assertSee('Eindstand')
        ->assertSee('1e Team A')
        ->assertSee('2e Team B')
        ->assertSee('3e Team C')
        ->assertSee('1e plaats')
        ->assertSee('2e plaats')
        ->assertSee('3e plaats');
});

test('the standings are provisional until all results are entered', function () {
    [$tournament, $category, $pool, $teams, $date] = makeStandingsTournament(['Team A', 'Team B', 'Team C']);

    $matchAB = makeStandingsMatch($category, $pool, $date, $teams[0], $teams[1]);
    makeStandingsMatch($category, $pool, $date, $teams[0], $teams[2]);

    MatchResult::factory()->for($matchAB, 'match')->create(['home_score' => 2, 'away_score' => 0]);

    $this->get(route('standings.show', $tournament))
        ->assertOk()
        ->assertSee('Tussenstand')
        ->assertDontSee('Eindstand');
});

test('results and standings are hidden after the visibility period ends', function () {
    [$tournament, $category, $pool, $teams, $date] = makeStandingsTournament(['Team A', 'Team B']);
    $match = makeStandingsMatch($category, $pool, $date, $teams[0], $teams[1]);

    MatchResult::factory()->for($match, 'match')->create(['home_score' => 1, 'away_score' => 0]);
    $tournament->update(['results_visible_until' => now()->subDay()->toDateString()]);

    $this->get(route('standings.show', $tournament))
        ->assertOk()
        ->assertSee('niet meer zichtbaar')
        ->assertDontSee('Poule A')
        ->assertDontSee('Team A');
});

test('results and standings remain visible through the configured end date', function () {
    [$tournament] = makeStandingsTournament(['Team A', 'Team B']);
    $tournament->update(['results_visible_until' => today()->toDateString()]);

    $this->get(route('standings.show', $tournament))
        ->assertOk()
        ->assertSee('Team A')
        ->assertDontSee('niet meer zichtbaar');
});

test('public standings do not expose contact or personal data', function () {
    [$tournament] = makeStandingsTournament(['Team A', 'Team B']);

    $this->get(route('standings.show', $tournament))
        ->assertOk()
        ->assertDontSee('Contact 1')
        ->assertDontSee('contact1@example.com')
        ->assertDontSee('06-00000001');
});
