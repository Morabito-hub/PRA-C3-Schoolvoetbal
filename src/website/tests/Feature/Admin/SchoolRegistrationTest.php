<?php

use App\Models\School;
use App\Models\SchoolRegistration;
use App\Models\Tournament;
use App\Models\User;

test('guests are redirected to the login page', function () {
    $this->get(route('admin.school-registrations.index'))
        ->assertRedirect(route('login'));
});

test('non-admin users cannot view the school registrations', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('admin.school-registrations.index'))
        ->assertForbidden();
});

test('admins can view the school registrations', function () {
    $admin = User::factory()->admin()->create();
    $tournament = Tournament::factory()->create(['name' => 'Schoolvoetbal 2026']);
    $school = School::factory()->create(['name' => 'Basisschool De Horizon']);

    SchoolRegistration::factory()
        ->for($school)
        ->for($tournament)
        ->create(['contact_name' => 'Juf Anouk']);

    $this->actingAs($admin)
        ->get(route('admin.school-registrations.index'))
        ->assertOk()
        ->assertSee('Basisschool De Horizon')
        ->assertSee('Schoolvoetbal 2026')
        ->assertSee('Juf Anouk');
});
