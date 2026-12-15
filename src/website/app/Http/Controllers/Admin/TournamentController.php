<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tournament;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TournamentController extends Controller
{
    /**
     * Show the tournaments that can be managed.
     */
    public function index(): View
    {
        $tournaments = Tournament::query()
            ->with(['dates.timeSlots', 'categories'])
            ->withCount('categories')
            ->orderByDesc('tournament_year')
            ->orderBy('name')
            ->get();

        return view('admin.tournaments.index', [
            'tournaments' => $tournaments,
        ]);
    }

    /**
     * Update how long results and standings remain visible to visitors.
     */
    public function updateResultsVisibility(Request $request, Tournament $tournament): RedirectResponse
    {
        $validated = $request->validate([
            'results_visible_until' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $tournament->update([
            'results_visible_until' => $validated['results_visible_until'] ?? null,
        ]);

        return back()->with('status', 'De zichtbaarheid van de uitslagen en standen is bijgewerkt.');
    }
}
