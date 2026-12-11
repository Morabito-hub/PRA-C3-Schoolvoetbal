<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pool;
use App\Models\Tournament;
use App\Services\PoolGenerator;
use App\Services\StandingsCalculator;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PoolController extends Controller
{
    /**
     * Show the pool division of the tournament.
     */
    public function index(Tournament $tournament, StandingsCalculator $standingsCalculator): View
    {
        $categories = $tournament->categories()
            ->withCount('teams')
            ->with([
                'dates',
                'pools' => fn ($query) => $query->orderBy('name'),
                'pools.teams.schoolRegistration.school',
                'pools.matches' => fn ($query) => $query->orderBy('starts_at'),
                'pools.matches.homeTeam.schoolRegistration.school',
                'pools.matches.awayTeam.schoolRegistration.school',
                'pools.matches.result',
                'pools.matches.tournamentCategory',
            ])
            ->orderBy('name')
            ->get();

        $confirmedDates = [];

        foreach ($categories as $category) {
            foreach ($category->dates as $date) {
                $confirmedDates[$category->id][$date->id] = (bool) $date->pivot->is_confirmed;
            }
        }

        $standings = [];

        foreach ($categories as $category) {
            foreach ($category->pools as $pool) {
                $standings[$pool->id] = $standingsCalculator->forPool($pool);
            }
        }

        return view('admin.pools.index', [
            'tournament' => $tournament,
            'categories' => $categories,
            'registrationClosed' => $tournament->isRegistrationClosed(),
            'confirmedDates' => $confirmedDates,
            'standings' => $standings,
        ]);
    }

    /**
     * Generate the pool division for the tournament.
     */
    public function store(Tournament $tournament, PoolGenerator $generator): RedirectResponse
    {
        if (! $tournament->isRegistrationClosed()) {
            return back()->with('error', 'De poule-indeling kan pas worden gemaakt nadat de inschrijving is gesloten.');
        }

        $hadSchedule = $tournament->matches()->exists();

        try {
            $createdPools = $generator->generateForTournament($tournament);
        } catch (DomainException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        if ($createdPools === 0) {
            return back()->with('error', 'Er zijn nog geen teams ingeschreven om in te delen.');
        }

        $message = $hadSchedule
            ? 'De poule-indeling is gemaakt. Het bestaande wedstrijdschema is verwijderd; genereer het opnieuw via de wedstrijdschema-pagina.'
            : 'De poule-indeling is gemaakt.';

        return back()->with('status', $message);
    }

    /**
     * Publish the pool division of the tournament.
     */
    public function publish(Tournament $tournament): RedirectResponse
    {
        $pools = $tournament->categories()
            ->with('pools')
            ->get()
            ->flatMap->pools;

        if ($pools->isEmpty()) {
            return back()->with('error', 'Er is nog geen poule-indeling om te publiceren.');
        }

        DB::transaction(function () use ($pools): void {
            $pools->whereNull('published_at')->each(
                fn (Pool $pool) => $pool->update(['published_at' => now()])
            );
        });

        return back()->with('status', 'De poule-indeling is gepubliceerd.');
    }
}
