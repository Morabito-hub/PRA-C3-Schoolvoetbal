<?php

use App\Models\User;

test('the dashboard renders for school users', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee("You're logged in!");
});

test('the dashboard shows registrations for admins', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Overzicht schoolinschrijvingen');
});
