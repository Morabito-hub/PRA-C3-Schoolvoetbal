<?php

use App\Models\Tournament;
use App\Models\TournamentCategory;
use App\Models\TournamentDate;
use App\Models\TournamentTimeSlot;

test('the registration form can be viewed', function () {
    $tournament = Tournament::factory()->create(['name' => 'Schoolvoetbal 2026']);
    $category = TournamentCategory::factory()->for($tournament)->create(['name' => 'Groep 5-6']);
    $date = TournamentDate::factory()->for($tournament)->create();
    $category->dates()->attach($date, ['is_confirmed' => true]);

    TournamentTimeSlot::create([
        'tournament_date_id' => $date->id,
        'name' => 'Ochtend',
        'starts_at' => '09:00',
        'ends_at' => '12:00',
        'max_schools' => 8,
    ]);

    $this->get(route('inschrijven'))
        ->assertOk()
        ->assertSee('School aanmelden')
        ->assertSee('Schoolvoetbal 2026')
        ->assertSee('Ochtend');
});
