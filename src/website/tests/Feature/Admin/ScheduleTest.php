<?php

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
 * @param  array<int, int>  $teamsPerSchool
 * @return array{0: Tournament, 1: TournamentCategory, 2: Pool, 3: Collection<int, Team>}
 */
function makeScheduleTournament(array $teamsPerSchool): array
{
    $tournament = Tournament::factory()->registrationClosed()->create();
    $category = TournamentCategory::factory()->for($tournament)->create();
    $pool = Pool::factory()->for($category)->create(['name' => 'Poule A']);

    $teams = collect();

    foreach ($teamsPerSchool as $teamCount) {
        $school = School::factory()->create();
        $registration = SchoolRegistration::factory()
            ->for($school)
            ->for($tournament)
            ->create();

        $teams = $teams->merge(
            Team::factory()
                ->count($teamCount)
                ->for($registration, 'schoolRegistration')
                ->for($category, 'tournamentCategory')
                ->create()
        );
    }

    $pool->teams()->attach($teams);

    return [$tournament, $category, $pool, $teams];
}

test('guests are redirected to the login page', function () {
    $tournament = Tournament::factory()->create();

    $this->get(route('admin.schedule.index', $tournament))
        ->assertRedirect(route('login'));
});

test('non-admin users cannot view the schedule', function () {
    $user = User::factory()->create();
    $tournament = Tournament::factory()->create();

    $this->actingAs($user)
        ->get(route('admin.schedule.index', $tournament))
        ->assertForbidden();
});

test('admins can view the schedule page', function () {
    $admin = User::factory()->admin()->create();
    $tournament = Tournament::factory()->create();

    $this->actingAs($admin)
        ->get(route('admin.schedule.index', $tournament))
        ->assertOk()
        ->assertSee('Wedstrijdschema');
});

test('a schedule cannot be generated without pools', function () {
    $admin = User::factory()->admin()->create();
    $tournament = Tournament::factory()->registrationClosed()->create();
    TournamentCategory::factory()->for($tournament)->create();

    $this->actingAs($admin)
        ->post(route('admin.schedule.store', $tournament))
        ->assertSessionHas('error');

    expect(TournamentMatch::count())->toBe(0);
});

test('a schedule is generated for every pool', function () {
    $admin = User::factory()->admin()->create();
    [$tournament, $category, $pool] = makeScheduleTournament([4]);
    $date = TournamentDate::factory()->for($tournament)->create();
    $category->dates()->attach($date, ['is_confirmed' => true]);

    $this->actingAs($admin)
        ->post(route('admin.schedule.store', $tournament))
        ->assertSessionHas('status');

    expect($pool->matches()->count())->toBe(6);
});

test('generated matches contain a date, time, and field', function () {
    $admin = User::factory()->admin()->create();
    [$tournament, $category, $pool] = makeScheduleTournament([4]);
    $date = TournamentDate::factory()->for($tournament)->create();
    $category->dates()->attach($date, ['is_confirmed' => true]);

    $this->actingAs($admin)->post(route('admin.schedule.store', $tournament));

    $match = $pool->matches()->first();

    expect($match->tournament_date_id)->not->toBeNull()
        ->and($match->starts_at)->not->toBeNull()
        ->and($match->field_name)->not->toBeNull();
});

test('teams from the same school do not meet in the first round where possible', function () {
    $admin = User::factory()->admin()->create();
    [$tournament, $category, $pool] = makeScheduleTournament([2, 2, 2]);
    $date = TournamentDate::factory()->for($tournament)->create();
    $category->dates()->attach($date, ['is_confirmed' => true]);

    $this->actingAs($admin)->post(route('admin.schedule.store', $tournament));

    $firstMatch = $pool->matches()->orderBy('starts_at')->first();
    $firstRoundMatches = $pool->matches()
        ->where('starts_at', $firstMatch->starts_at)
        ->with(['homeTeam.schoolRegistration', 'awayTeam.schoolRegistration'])
        ->get();

    expect($firstRoundMatches)->not->toBeEmpty();

    foreach ($firstRoundMatches as $match) {
        expect($match->homeTeam->schoolRegistration->school_id)
            ->not->toBe($match->awayTeam->schoolRegistration->school_id);
    }
});

test('admins can preview the schedule before publishing', function () {
    $admin = User::factory()->admin()->create();
    [$tournament, $category, $pool] = makeScheduleTournament([4]);
    $date = TournamentDate::factory()->for($tournament)->create();
    $category->dates()->attach($date, ['is_confirmed' => true]);

    $this->actingAs($admin)->post(route('admin.schedule.store', $tournament));

    $match = $pool->matches()->with(['homeTeam', 'awayTeam'])->first();

    $this->actingAs($admin)
        ->get(route('admin.schedule.index', $tournament))
        ->assertOk()
        ->assertSee($match->homeTeam->name)
        ->assertSee($match->awayTeam->name)
        ->assertSee('Niet gepubliceerd');

    expect($match->published_at)->toBeNull();
});

test('admins can publish the schedule', function () {
    $admin = User::factory()->admin()->create();
    [$tournament, $category, $pool] = makeScheduleTournament([4]);
    $date = TournamentDate::factory()->for($tournament)->create();
    $category->dates()->attach($date, ['is_confirmed' => true]);

    $this->actingAs($admin)->post(route('admin.schedule.store', $tournament));

    $this->actingAs($admin)
        ->post(route('admin.schedule.publish', $tournament))
        ->assertSessionHas('status');

    expect($pool->matches()->whereNull('published_at')->count())->toBe(0)
        ->and($tournament->refresh()->schedule_published_at)->not->toBeNull();
});

test('a published schedule cannot be regenerated', function () {
    $admin = User::factory()->admin()->create();
    [$tournament, $category, $pool] = makeScheduleTournament([4]);
    $date = TournamentDate::factory()->for($tournament)->create();
    $category->dates()->attach($date, ['is_confirmed' => true]);

    $this->actingAs($admin)->post(route('admin.schedule.store', $tournament));
    $this->actingAs($admin)->post(route('admin.schedule.publish', $tournament));

    $this->actingAs($admin)
        ->post(route('admin.schedule.store', $tournament))
        ->assertSessionHas('error');

    expect($pool->matches()->count())->toBe(6);
});

test('unconfirmed date plans are shown as provisional', function () {
    $admin = User::factory()->admin()->create();
    [$tournament, $category] = makeScheduleTournament([4]);
    $date = TournamentDate::factory()->for($tournament)->create();
    $category->dates()->attach($date, ['is_confirmed' => false]);

    $this->actingAs($admin)->post(route('admin.schedule.store', $tournament));

    $this->actingAs($admin)
        ->get(route('admin.schedule.index', $tournament))
        ->assertOk()
        ->assertSee('Voorlopig');
});

test('confirmed dates are used before unconfirmed dates', function () {
    $admin = User::factory()->admin()->create();
    [$tournament, $category, $pool] = makeScheduleTournament([4]);
    $unconfirmed = TournamentDate::factory()->for($tournament)->create(['date' => now()->addWeek()->toDateString()]);
    $confirmed = TournamentDate::factory()->for($tournament)->create(['date' => now()->addWeeks(2)->toDateString()]);
    $category->dates()->attach($unconfirmed, ['is_confirmed' => false]);
    $category->dates()->attach($confirmed, ['is_confirmed' => true]);

    $this->actingAs($admin)->post(route('admin.schedule.store', $tournament));

    expect($pool->matches()->pluck('tournament_date_id')->unique()->all())->toBe([$confirmed->id]);
});

test('matches are left unscheduled when no tournament dates are available', function () {
    $admin = User::factory()->admin()->create();
    [$tournament, $category, $pool] = makeScheduleTournament([4]);

    $this->actingAs($admin)
        ->post(route('admin.schedule.store', $tournament))
        ->assertSessionHas('status');

    expect($pool->matches()->whereNull('tournament_date_id')->count())->toBe(6);

    $this->actingAs($admin)
        ->post(route('admin.schedule.publish', $tournament))
        ->assertSessionHas('error');
});

test('non-admin users cannot generate or publish a schedule', function () {
    $user = User::factory()->create();
    $tournament = Tournament::factory()->registrationClosed()->create();

    $this->actingAs($user)
        ->post(route('admin.schedule.store', $tournament))
        ->assertForbidden();

    $this->actingAs($user)
        ->post(route('admin.schedule.publish', $tournament))
        ->assertForbidden();
});
