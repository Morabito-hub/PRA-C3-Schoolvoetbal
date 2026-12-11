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
use App\Services\StandingsCalculator;

/**
 * @return array{0: Tournament, 1: TournamentCategory, 2: Pool, 3: TournamentMatch, 4: Team, 5: Team}
 */
function makeResultTournament(): array
{
    $tournament = Tournament::factory()->registrationClosed()->create();
    $category = TournamentCategory::factory()->for($tournament)->create(['name' => 'Groep 5-6']);
    $pool = Pool::factory()->for($category)->create(['name' => 'Poule A']);
    $date = TournamentDate::factory()->for($tournament)->create();

    $school = School::factory()->create();
    $registration = SchoolRegistration::factory()->for($school)->for($tournament)->create();

    $home = Team::factory()
        ->for($registration, 'schoolRegistration')
        ->for($category, 'tournamentCategory')
        ->create(['name' => 'Team Thuis']);

    $away = Team::factory()
        ->for($registration, 'schoolRegistration')
        ->for($category, 'tournamentCategory')
        ->create(['name' => 'Team Uit']);

    $pool->teams()->attach([$home->id, $away->id]);

    $match = TournamentMatch::factory()
        ->for($category, 'tournamentCategory')
        ->for($pool)
        ->for($date, 'tournamentDate')
        ->create([
            'home_team_id' => $home->id,
            'away_team_id' => $away->id,
        ]);

    return [$tournament, $category, $pool, $match, $home, $away];
}

test('guests are redirected to the login page', function () {
    [$tournament, , , $match] = makeResultTournament();

    $this->get(route('admin.results.index', $tournament))
        ->assertRedirect(route('login'));

    $this->post(route('admin.results.store', [$tournament, $match]), [
        'home_score' => 1,
        'away_score' => 0,
    ])->assertRedirect(route('login'));
});

test('non-admin users cannot view or enter scores', function () {
    $user = User::factory()->create();
    [$tournament, , , $match] = makeResultTournament();

    $this->actingAs($user)
        ->get(route('admin.results.index', $tournament))
        ->assertForbidden();

    $this->actingAs($user)
        ->post(route('admin.results.store', [$tournament, $match]), [
            'home_score' => 1,
            'away_score' => 0,
        ])
        ->assertForbidden();

    expect(MatchResult::count())->toBe(0);
});

test('admins can view the results page', function () {
    $admin = User::factory()->admin()->create();
    [$tournament] = makeResultTournament();

    $this->actingAs($admin)
        ->get(route('admin.results.index', $tournament))
        ->assertOk()
        ->assertSee('Uitslagen')
        ->assertSee('Poule A');
});

test('admins can enter a score for a match', function () {
    $admin = User::factory()->admin()->create();
    [$tournament, , , $match] = makeResultTournament();

    $this->actingAs($admin)
        ->post(route('admin.results.store', [$tournament, $match]), [
            'home_score' => 3,
            'away_score' => 1,
        ])
        ->assertRedirect()
        ->assertSessionHas('status');

    $result = $match->fresh()->result;

    expect($result)->not->toBeNull()
        ->and($result->match_id)->toBe($match->id)
        ->and($result->home_score)->toBe(3)
        ->and($result->away_score)->toBe(1)
        ->and($result->recorded_by_user_id)->toBe($admin->id);
});

test('admins can modify an existing score', function () {
    $admin = User::factory()->admin()->create();
    [$tournament, , , $match] = makeResultTournament();

    $this->actingAs($admin)->post(route('admin.results.store', [$tournament, $match]), [
        'home_score' => 3,
        'away_score' => 1,
    ]);

    $this->actingAs($admin)
        ->post(route('admin.results.store', [$tournament, $match]), [
            'home_score' => 2,
            'away_score' => 2,
        ])
        ->assertSessionHas('status');

    expect(MatchResult::count())->toBe(1)
        ->and($match->fresh()->result->home_score)->toBe(2)
        ->and($match->fresh()->result->away_score)->toBe(2);
});

test('the saved score is shown at the match', function () {
    $admin = User::factory()->admin()->create();
    [$tournament, , , $match] = makeResultTournament();

    $this->actingAs($admin)->post(route('admin.results.store', [$tournament, $match]), [
        'home_score' => 7,
        'away_score' => 4,
    ]);

    $this->actingAs($admin)
        ->get(route('admin.results.index', $tournament))
        ->assertOk()
        ->assertSee('value="7"', false)
        ->assertSee('value="4"', false);
});

test('standings are updated after a score is entered', function () {
    $admin = User::factory()->admin()->create();
    [$tournament, , $pool, $match, $home, $away] = makeResultTournament();

    $this->actingAs($admin)->post(route('admin.results.store', [$tournament, $match]), [
        'home_score' => 3,
        'away_score' => 1,
    ]);

    $standings = app(StandingsCalculator::class)->forPool($pool);

    $homeRow = $standings->firstWhere('team.id', $home->id);
    $awayRow = $standings->firstWhere('team.id', $away->id);

    expect($homeRow['played'])->toBe(1)
        ->and($homeRow['won'])->toBe(1)
        ->and($homeRow['goals_for'])->toBe(3)
        ->and($homeRow['goals_against'])->toBe(1)
        ->and($homeRow['goal_difference'])->toBe(2)
        ->and($homeRow['points'])->toBe(3)
        ->and($awayRow['played'])->toBe(1)
        ->and($awayRow['lost'])->toBe(1)
        ->and($awayRow['points'])->toBe(0);
});

test('a draw awards one point to both teams', function () {
    $admin = User::factory()->admin()->create();
    [$tournament, , $pool, $match, $home, $away] = makeResultTournament();

    $this->actingAs($admin)->post(route('admin.results.store', [$tournament, $match]), [
        'home_score' => 2,
        'away_score' => 2,
    ]);

    $standings = app(StandingsCalculator::class)->forPool($pool);

    expect($standings->firstWhere('team.id', $home->id)['points'])->toBe(1)
        ->and($standings->firstWhere('team.id', $away->id)['points'])->toBe(1);
});

test('the pool overview shows the standings', function () {
    $admin = User::factory()->admin()->create();
    [$tournament, , , $match, $home] = makeResultTournament();

    $this->actingAs($admin)->post(route('admin.results.store', [$tournament, $match]), [
        'home_score' => 3,
        'away_score' => 1,
    ]);

    $this->actingAs($admin)
        ->get(route('admin.pools.index', $tournament))
        ->assertOk()
        ->assertSee('Punten')
        ->assertSee($home->name);
});

test('scores must be valid non-negative integers', function () {
    $admin = User::factory()->admin()->create();
    [$tournament, , , $match] = makeResultTournament();

    $this->actingAs($admin)
        ->post(route('admin.results.store', [$tournament, $match]), [
            'home_score' => -1,
            'away_score' => 'abc',
        ])
        ->assertSessionHasErrors(['home_score', 'away_score']);

    expect(MatchResult::count())->toBe(0);
});

test('a score cannot be entered for a match from another tournament', function () {
    $admin = User::factory()->admin()->create();
    [$tournament] = makeResultTournament();
    [, , , $otherMatch] = makeResultTournament();

    $this->actingAs($admin)
        ->post(route('admin.results.store', [$tournament, $otherMatch]), [
            'home_score' => 1,
            'away_score' => 0,
        ])
        ->assertNotFound();

    expect(MatchResult::count())->toBe(0);
});

test('teams with the same name are distinguished by their school', function () {
    $admin = User::factory()->admin()->create();
    $tournament = Tournament::factory()->registrationClosed()->create();
    $category = TournamentCategory::factory()->for($tournament)->create();
    $pool = Pool::factory()->for($category)->create(['name' => 'Poule A']);
    $date = TournamentDate::factory()->for($tournament)->create();

    $schoolA = School::factory()->create(['name' => 'School A']);
    $schoolB = School::factory()->create(['name' => 'School B']);

    $registrationA = SchoolRegistration::factory()->for($schoolA)->for($tournament)->create();
    $registrationB = SchoolRegistration::factory()->for($schoolB)->for($tournament)->create();

    $home = Team::factory()
        ->for($registrationA, 'schoolRegistration')
        ->for($category, 'tournamentCategory')
        ->create(['name' => 'Team 1']);

    $away = Team::factory()
        ->for($registrationB, 'schoolRegistration')
        ->for($category, 'tournamentCategory')
        ->create(['name' => 'Team 1']);

    $pool->teams()->attach([$home->id, $away->id]);

    TournamentMatch::factory()
        ->for($category, 'tournamentCategory')
        ->for($pool)
        ->for($date, 'tournamentDate')
        ->create([
            'home_team_id' => $home->id,
            'away_team_id' => $away->id,
        ]);

    $this->actingAs($admin)
        ->get(route('admin.results.index', $tournament))
        ->assertOk()
        ->assertSee('School A')
        ->assertSee('School B');
});
