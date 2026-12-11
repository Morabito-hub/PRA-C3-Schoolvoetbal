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
