<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MatchResult;
use App\Models\Tournament;
use App\Models\TournamentMatch;
use App\Services\StandingsCalculator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MatchResultController extends Controller
{
    /**
     * Show the matches for which a result can be entered.
     */
    public function index(Tournament $tournament, StandingsCalculator $standingsCalculator): View
    {
        $categories = $tournament->categories()
            ->with([
                'pools' => fn ($query) => $query->orderBy('name'),
                'pools.teams.schoolRegistration.school',
                'pools.matches' => fn ($query) => $query->orderBy('starts_at'),
                'pools.matches.homeTeam.schoolRegistration.school',
                'pools.matches.awayTeam.schoolRegistration.school',
                'pools.matches.tournamentDate',
                'pools.matches.result',
            ])
            ->orderBy('name')
            ->get();

        $standings = [];

        foreach ($categories as $category) {
            foreach ($category->pools as $pool) {
                $standings[$pool->id] = $standingsCalculator->forPool($pool);
            }
        }

        return view('admin.results.index', [
            'tournament' => $tournament,
            'categories' => $categories,
            'standings' => $standings,
        ]);
    }

    /**
     * Store or update the result of a match.
     */
    public function store(Request $request, Tournament $tournament, TournamentMatch $match): RedirectResponse
    {
        $this->ensureMatchBelongsToTournament($tournament, $match);

        $validated = $request->validate([
            'home_score' => ['required', 'integer', 'min:0', 'max:255'],
            'away_score' => ['required', 'integer', 'min:0', 'max:255'],
        ]);

        MatchResult::updateOrCreate(
            ['match_id' => $match->id],
            [
                'home_score' => $validated['home_score'],
                'away_score' => $validated['away_score'],
                'no_show_team_id' => null,
                'recorded_by_user_id' => $request->user()->id,
                'recorded_at' => now(),
            ],
        );

        return back()->with('status', 'De uitslag is opgeslagen.');
    }

    /**
     * Register a no-show and award the opponent a 3-0 win.
     */
    public function storeNoShow(Request $request, Tournament $tournament, TournamentMatch $match): RedirectResponse
    {
        $this->ensureMatchBelongsToTournament($tournament, $match);

        $validated = $request->validate([
            'no_show_team_id' => ['required', 'integer', Rule::in([$match->home_team_id, $match->away_team_id])],
        ]);

        $noShowTeamId = (int) $validated['no_show_team_id'];

        MatchResult::updateOrCreate(
            ['match_id' => $match->id],
            [
                'home_score' => $noShowTeamId === $match->home_team_id ? 0 : 3,
                'away_score' => $noShowTeamId === $match->away_team_id ? 0 : 3,
                'no_show_team_id' => $noShowTeamId,
                'recorded_by_user_id' => $request->user()->id,
                'recorded_at' => now(),
            ],
        );

        return back()->with('status', 'De no-show is geregistreerd. De tegenpartij krijgt een 3–0 overwinning.');
    }

    /**
     * Ensure the match belongs to the given tournament.
     */
    private function ensureMatchBelongsToTournament(Tournament $tournament, TournamentMatch $match): void
    {
        $belongsToTournament = $tournament->categories()
            ->whereKey($match->tournament_category_id)
            ->exists();

        if (! $belongsToTournament) {
            abort(404);
        }
    }
}
