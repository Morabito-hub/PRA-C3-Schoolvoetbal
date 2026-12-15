<?php

use App\Models\Tournament;
use App\Models\TournamentCategory;
use App\Models\TournamentDate;
use App\Models\User;

test('guests are redirected to the login page', function () {
    $this->get(route('admin.tournaments.index'))
        ->assertRedirect(route('login'));
});

test('non-admin users cannot view the tournament overview', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('admin.tournaments.index'))
        ->assertForbidden();
});

test('admins can view the tournament overview with dates and categories', function () {
    $admin = User::factory()->admin()->create();
    $tournament = Tournament::factory()->create(['name' => 'Schoolvoetbal 2026']);
    TournamentCategory::factory()->for($tournament)->create(['name' => 'Groep 5-6']);
    TournamentDate::factory()->for($tournament)->create();

    $this->actingAs($admin)
        ->get(route('admin.tournaments.index'))
        ->assertOk()
        ->assertSee('Schoolvoetbal 2026')
        ->assertSee('Groep 5-6')
        ->assertSee('Datums');
});

test('guests are redirected when updating results visibility', function () {
    $tournament = Tournament::factory()->create();

    $this->post(route('admin.tournaments.results-visibility', $tournament), [
        'results_visible_until' => '2026-12-31',
    ])->assertRedirect(route('login'));
});

test('non-admin users cannot update results visibility', function () {
    $user = User::factory()->create();
    $tournament = Tournament::factory()->create();

    $this->actingAs($user)
        ->post(route('admin.tournaments.results-visibility', $tournament), [
            'results_visible_until' => '2026-12-31',
        ])
        ->assertForbidden();

    expect($tournament->fresh()->results_visible_until)->toBeNull();
});

test('admins can set and clear the results visibility end date', function () {
    $admin = User::factory()->admin()->create();
    $tournament = Tournament::factory()->create();

    $this->actingAs($admin)
        ->post(route('admin.tournaments.results-visibility', $tournament), [
            'results_visible_until' => '2026-12-31',
        ])
        ->assertRedirect()
        ->assertSessionHas('status');

    expect($tournament->fresh()->results_visible_until->toDateString())->toBe('2026-12-31');

    $this->actingAs($admin)
        ->post(route('admin.tournaments.results-visibility', $tournament), [
            'results_visible_until' => '',
        ])
        ->assertRedirect()
        ->assertSessionHas('status');

    expect($tournament->fresh()->results_visible_until)->toBeNull();
});

test('the results visibility end date must be a valid date', function () {
    $admin = User::factory()->admin()->create();
    $tournament = Tournament::factory()->create();

    $this->actingAs($admin)
        ->post(route('admin.tournaments.results-visibility', $tournament), [
            'results_visible_until' => 'not-a-date',
        ])
        ->assertSessionHasErrors('results_visible_until');

    expect($tournament->fresh()->results_visible_until)->toBeNull();
});
