<?php

namespace App\Http\Controllers;

use App\Models\TournamentDate;
use App\Models\TournamentTimeSlot;
use Illuminate\Http\Request;

class TournamentTimeSlotController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tournament_date_id' => ['required', 'exists:tournament_dates,id'],
            'name' => ['required', 'string', 'max:100'],
            'starts_at' => ['required', 'date_format:H:i'],
            'ends_at' => ['required', 'date_format:H:i', 'after:starts_at'],
            'max_schools' => ['nullable', 'integer', 'min:1'],
        ]);

        TournamentDate::findOrFail($validated['tournament_date_id']);

        TournamentTimeSlot::create($validated);

        return back()->with('success', 'Het tijdslot is aangemaakt.');
    }

    public function destroy(TournamentTimeSlot $tournamentTimeSlot)
    {
        $tournamentTimeSlot->delete();

        return back()->with('success', 'Het tijdslot is verwijderd.');
    }
}
