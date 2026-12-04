<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pool;
use App\Models\Tournament;
use App\Services\PoolGenerator;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PoolController extends Controller
{
    /**
     * Show the pool division of the tournament.
     */
    public function index(Tournament $tournament): View
    {
        $categories = $tournament->categories()
            ->withCount('teams')
            ->with([
                'pools' => fn ($query) => $query->orderBy('name'),
                'pools.teams.schoolRegistration.school',
            ])
            ->orderBy('name')
            ->get();

        return view('admin.pools.index', [
            'tournament' => $tournament,
            'categories' => $categories,
            'registrationClosed' => $tournament->isRegistrationClosed(),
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

        try {
            $createdPools = $generator->generateForTournament($tournament);
        } catch (DomainException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        if ($createdPools === 0) {
            return back()->with('error', 'Er zijn nog geen teams ingeschreven om in te delen.');
        }

        return back()->with('status', 'De poule-indeling is gemaakt.');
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
