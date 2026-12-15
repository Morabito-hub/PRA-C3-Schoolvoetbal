<?php

namespace App\Http\Controllers;

use App\Models\Tournament;
use App\Models\TournamentMatch;
use App\Services\StandingsCalculator;
use Illuminate\View\View;

class StandingsController extends Controller
{
    /**
     * Show the tournaments whose standings can be viewed.
     */
    public function index(): View
    {
        $tournaments = Tournament::query()
            ->orderByDesc('tournament_year')
            ->orderBy('name')
            ->get();

        return view('standings.index', [
            'tournaments' => $tournaments,
        ]);
    }

    /**
     * Show the standings and results of a tournament.
     */
    public function show(Tournament $tournament, StandingsCalculator $standingsCalculator): View
    {
        if (! $tournament->resultsAreVisible()) {
            return view('standings.show', [
                'tournament' => $tournament,
                'categories' => collect(),
                'standings' => [],
                'poolFinals' => [],
                'poolResults' => [],
                'resultsVisible' => false,
            ]);
        }

        $categories = $tournament->categories()
            ->whereHas('pools', fn ($query) => $query->whereNotNull('published_at'))
            ->with([
                'pools' => fn ($query) => $query->whereNotNull('published_at')->orderBy('name'),
                'pools.teams.schoolRegistration.school',
                'pools.matches' => fn ($query) => $query->orderBy('starts_at')->orderBy('id'),
                'pools.matches.homeTeam.schoolRegistration.school',
                'pools.matches.awayTeam.schoolRegistration.school',
                'pools.matches.result',
            ])
            ->orderBy('name')
            ->get();

        $standings = [];
        $poolFinals = [];
        $poolResults = [];

        foreach ($categories as $category) {
            foreach ($category->pools as $pool) {
                $standings[$pool->id] = $standingsCalculator->forPool($pool);
                $poolResults[$pool->id] = $pool->matches->filter(
                    fn (TournamentMatch $match): bool => $match->result !== null
                );
                $poolFinals[$pool->id] = $pool->matches->isNotEmpty()
                    && $poolResults[$pool->id]->count() === $pool->matches->count();
            }
        }

        return view('standings.show', [
            'tournament' => $tournament,
            'categories' => $categories,
            'standings' => $standings,
            'poolFinals' => $poolFinals,
            'poolResults' => $poolResults,
            'resultsVisible' => true,
        ]);
    }
}
