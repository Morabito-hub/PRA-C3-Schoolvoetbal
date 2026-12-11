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
use App\Services\ScheduleGenerator;

test('guests are redirected to the login page', function () {
    $tournament = Tournament::factory()->create();

    $this->get(route('admin.pools.index', $tournament))
        ->assertRedirect(route('login'));
});

test('non-admin users cannot view the pool overview', function () {
    $user = User::factory()->create();
    $tournament = Tournament::factory()->create();

    $this->actingAs($user)
        ->get(route('admin.pools.index', $tournament))
        ->assertForbidden();
});

test('admins can view the pool overview', function () {
    $admin = User::factory()->admin()->create();
    $tournament = Tournament::factory()->create();
    TournamentCategory::factory()->for($tournament)->create(['name' => 'Groep 5-6']);

    $this->actingAs($admin)
        ->get(route('admin.pools.index', $tournament))
        ->assertOk()
        ->assertSee('Groep 5-6');
});

test('admins can view the tournament overview', function () {
    $admin = User::factory()->admin()->create();
    $tournament = Tournament::factory()->create(['name' => 'Schoolvoetbal 2026']);

    $this->actingAs($admin)
        ->get(route('admin.tournaments.index'))
        ->assertOk()
        ->assertSee('Schoolvoetbal 2026');
});

test('pools cannot be generated before the registration closes', function () {
    $admin = User::factory()->admin()->create();
    $tournament = Tournament::factory()->registrationOpen()->create();
    $category = TournamentCategory::factory()->for($tournament)->create();
    $registration = SchoolRegistration::factory()->for($tournament)->create();

    Team::factory()
        ->for($registration, 'schoolRegistration')
        ->for($category, 'tournamentCategory')
        ->create();

    $this->actingAs($admin)
        ->post(route('admin.pools.store', $tournament))
        ->assertRedirect()
        ->assertSessionHas('error');

    expect(Pool::count())->toBe(0);
});

test('pools are generated for every category after the registration closes', function () {
    $admin = User::factory()->admin()->create();
    $tournament = Tournament::factory()->registrationClosed()->create();
    $categoryA = TournamentCategory::factory()->for($tournament)->create(['name' => 'Groep 3-4']);
    $categoryB = TournamentCategory::factory()->for($tournament)->create(['name' => 'Groep 5-6']);

    foreach ([$categoryA, $categoryB] as $category) {
        $registration = SchoolRegistration::factory()->for($tournament)->create();

        Team::factory()
            ->count(4)
            ->for($registration, 'schoolRegistration')
            ->for($category, 'tournamentCategory')
            ->create();
    }

    $this->actingAs($admin)
        ->post(route('admin.pools.store', $tournament))
        ->assertRedirect()
        ->assertSessionHas('status');

    expect($categoryA->pools()->count())->toBe(1)
        ->and($categoryB->pools()->count())->toBe(1)
        ->and($categoryA->pools()->first()->teams()->count())->toBe(4);
});

test('the number of pools depends on the number of teams', function (int $teamCount, int $expectedPools) {
    $admin = User::factory()->admin()->create();
    $tournament = Tournament::factory()->registrationClosed()->create();
    $category = TournamentCategory::factory()->for($tournament)->create();
    $registration = SchoolRegistration::factory()->for($tournament)->create();

    Team::factory()
        ->count($teamCount)
        ->for($registration, 'schoolRegistration')
        ->for($category, 'tournamentCategory')
        ->create();

    $this->actingAs($admin)
        ->post(route('admin.pools.store', $tournament))
        ->assertSessionHas('status');

    expect($category->pools()->count())->toBe($expectedPools);
})->with([
    'one team' => [1, 1],
    'four teams' => [4, 1],
    'five teams' => [5, 2],
    'eight teams' => [8, 2],
    'nine teams' => [9, 3],
]);

test('teams from the same school are spread across pools', function () {
    $admin = User::factory()->admin()->create();
    $tournament = Tournament::factory()->registrationClosed()->create();
    $category = TournamentCategory::factory()->for($tournament)->create();

    $schools = School::factory()->count(3)->create();

    foreach ($schools as $school) {
        $registration = SchoolRegistration::factory()
            ->for($school)
            ->for($tournament)
            ->create();

        Team::factory()
            ->count(2)
            ->for($registration, 'schoolRegistration')
            ->for($category, 'tournamentCategory')
            ->create();
    }

    $this->actingAs($admin)
        ->post(route('admin.pools.store', $tournament))
        ->assertSessionHas('status');

    $pools = $category->pools()->with('teams.schoolRegistration')->get();

    expect($pools)->toHaveCount(2);

    foreach ($pools as $pool) {
        $schoolIds = $pool->teams->pluck('schoolRegistration.school_id');

        expect($schoolIds->unique())->toHaveCount($schoolIds->count());
    }

    foreach ($schools as $school) {
        $poolIds = Pool::query()
            ->whereHas('teams.schoolRegistration', fn ($query) => $query->where('school_id', $school->id))
            ->pluck('id');

        expect($poolIds->unique())->toHaveCount(2);
    }
});

test('teams from the same school are separated into different pools', function () {
    $admin = User::factory()->admin()->create();
    $tournament = Tournament::factory()->registrationClosed()->create();
    $category = TournamentCategory::factory()->for($tournament)->create();

    $schools = School::factory()->count(2)->create();

    foreach ($schools as $school) {
        $registration = SchoolRegistration::factory()
            ->for($school)
            ->for($tournament)
            ->create();

        Team::factory()
            ->count(2)
            ->for($registration, 'schoolRegistration')
            ->for($category, 'tournamentCategory')
            ->create();
    }

    $this->actingAs($admin)
        ->post(route('admin.pools.store', $tournament))
        ->assertSessionHas('status');

    $pools = $category->pools()->with('teams.schoolRegistration')->get();

    expect($pools)->toHaveCount(2);

    foreach ($pools as $pool) {
        $schoolIds = $pool->teams->pluck('schoolRegistration.school_id');

        expect($schoolIds->unique())->toHaveCount($schoolIds->count());
    }
});

test('the generated schedule does not pair teams from the same school', function () {
    $admin = User::factory()->admin()->create();
    $tournament = Tournament::factory()->registrationClosed()->create();
    $category = TournamentCategory::factory()->for($tournament)->create();

    $date = TournamentDate::factory()->for($tournament)->create();
    $category->dates()->attach($date, ['is_confirmed' => true]);

    $schools = School::factory()->count(2)->create();

    foreach ($schools as $school) {
        $registration = SchoolRegistration::factory()
            ->for($school)
            ->for($tournament)
            ->create();

        Team::factory()
            ->count(2)
            ->for($registration, 'schoolRegistration')
            ->for($category, 'tournamentCategory')
            ->create();
    }

    $this->actingAs($admin)->post(route('admin.pools.store', $tournament));
    app(ScheduleGenerator::class)->generateForTournament($tournament);

    $matches = $category->matches()
        ->with(['homeTeam.schoolRegistration', 'awayTeam.schoolRegistration'])
        ->get();

    expect($matches)->not->toBeEmpty();

    foreach ($matches as $match) {
        expect($match->homeTeam->schoolRegistration->school_id)
            ->not->toBe($match->awayTeam->schoolRegistration->school_id);
    }
});

test('admins can view unpublished pools before publishing them', function () {
    $admin = User::factory()->admin()->create();
    $tournament = Tournament::factory()->registrationClosed()->create();
    $category = TournamentCategory::factory()->for($tournament)->create();
    $registration = SchoolRegistration::factory()->for($tournament)->create();

    Team::factory()
        ->count(4)
        ->for($registration, 'schoolRegistration')
        ->for($category, 'tournamentCategory')
        ->create();

    $this->actingAs($admin)->post(route('admin.pools.store', $tournament));

    $pool = $category->pools()->first();

    $this->actingAs($admin)
        ->get(route('admin.pools.index', $tournament))
        ->assertOk()
        ->assertSee($pool->name)
        ->assertSee('Niet gepubliceerd');

    expect($pool->published_at)->toBeNull();
});

test('admins can publish the pool division', function () {
    $admin = User::factory()->admin()->create();
    $tournament = Tournament::factory()->registrationClosed()->create();
    $category = TournamentCategory::factory()->for($tournament)->create();
    $registration = SchoolRegistration::factory()->for($tournament)->create();

    Team::factory()
        ->count(4)
        ->for($registration, 'schoolRegistration')
        ->for($category, 'tournamentCategory')
        ->create();

    $this->actingAs($admin)->post(route('admin.pools.store', $tournament));

    $this->actingAs($admin)
        ->post(route('admin.pools.publish', $tournament))
        ->assertRedirect()
        ->assertSessionHas('status');

    expect($category->pools()->whereNull('published_at')->count())->toBe(0);
});

test('pools cannot be regenerated after they are published', function () {
    $admin = User::factory()->admin()->create();
    $tournament = Tournament::factory()->registrationClosed()->create();
    $category = TournamentCategory::factory()->for($tournament)->create();
    $registration = SchoolRegistration::factory()->for($tournament)->create();

    Team::factory()
        ->count(4)
        ->for($registration, 'schoolRegistration')
        ->for($category, 'tournamentCategory')
        ->create();

    $this->actingAs($admin)->post(route('admin.pools.store', $tournament));
    $this->actingAs($admin)->post(route('admin.pools.publish', $tournament));

    $this->actingAs($admin)
        ->post(route('admin.pools.store', $tournament))
        ->assertSessionHas('error');

    expect($category->pools()->count())->toBe(1);
});

test('pools are not generated when no teams are registered', function () {
    $admin = User::factory()->admin()->create();
    $tournament = Tournament::factory()->registrationClosed()->create();
    $category = TournamentCategory::factory()->for($tournament)->create();

    $this->actingAs($admin)
        ->post(route('admin.pools.store', $tournament))
        ->assertSessionHas('error');

    expect($category->pools()->count())->toBe(0);
});

test('non-admin users cannot generate or publish pools', function () {
    $user = User::factory()->create();
    $tournament = Tournament::factory()->registrationClosed()->create();

    $this->actingAs($user)
        ->post(route('admin.pools.store', $tournament))
        ->assertForbidden();

    $this->actingAs($user)
        ->post(route('admin.pools.publish', $tournament))
        ->assertForbidden();
});

test('regenerating pools removes the existing schedule', function () {
    $admin = User::factory()->admin()->create();
    $tournament = Tournament::factory()->registrationClosed()->create();
    $category = TournamentCategory::factory()->for($tournament)->create();
    $registration = SchoolRegistration::factory()->for($tournament)->create();

    Team::factory()
        ->count(4)
        ->for($registration, 'schoolRegistration')
        ->for($category, 'tournamentCategory')
        ->create();

    $date = TournamentDate::factory()->for($tournament)->create();
    $category->dates()->attach($date, ['is_confirmed' => true]);

    $this->actingAs($admin)->post(route('admin.pools.store', $tournament));
    app(ScheduleGenerator::class)->generateForTournament($tournament);

    expect(TournamentMatch::count())->toBe(6);

    $this->actingAs($admin)
        ->post(route('admin.pools.store', $tournament))
        ->assertSessionHas('status');

    expect(TournamentMatch::count())->toBe(0)
        ->and($category->pools()->count())->toBe(1);
});

test('pools cannot be regenerated after the schedule is published', function () {
    $admin = User::factory()->admin()->create();
    $tournament = Tournament::factory()->registrationClosed()->create();
    $category = TournamentCategory::factory()->for($tournament)->create();
    $registration = SchoolRegistration::factory()->for($tournament)->create();

    Team::factory()
        ->count(4)
        ->for($registration, 'schoolRegistration')
        ->for($category, 'tournamentCategory')
        ->create();

    $date = TournamentDate::factory()->for($tournament)->create();
    $category->dates()->attach($date, ['is_confirmed' => true]);

    $this->actingAs($admin)->post(route('admin.pools.store', $tournament));
    app(ScheduleGenerator::class)->generateForTournament($tournament);
    $this->actingAs($admin)->post(route('admin.schedule.publish', $tournament));

    $this->actingAs($admin)
        ->post(route('admin.pools.store', $tournament))
        ->assertSessionHas('error');

    expect($category->pools()->count())->toBe(1)
        ->and(TournamentMatch::count())->toBe(6);
});
