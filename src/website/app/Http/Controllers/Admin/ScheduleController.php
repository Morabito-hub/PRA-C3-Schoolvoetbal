<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tournament;
use App\Models\TournamentMatch;
use App\Services\ScheduleGenerator;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    /**
     * Show the generated match schedule.
     */
    public function index(Tournament $tournament): View
    {
        $matches = $tournament->matches()
            ->with([
                'tournamentCategory',
                'pool',
                'tournamentDate',
                'homeTeam.schoolRegistration.school',
                'awayTeam.schoolRegistration.school',
                'result',
            ])
            ->orderBy('tournament_date_id')
            ->orderBy('starts_at')
            ->orderBy('field_name')
            ->get();

        $confirmedDates = [];

        $tournament->categories()
            ->with('dates')
            ->get()
            ->each(function ($category) use (&$confirmedDates): void {
                foreach ($category->dates as $date) {
                    $confirmedDates[$category->id][$date->id] = (bool) $date->pivot->is_confirmed;
                }
            });

        $scheduledMatches = $matches->whereNotNull('tournament_date_id');
        $unscheduledMatches = $matches->whereNull('tournament_date_id');

        $dateGroups = $scheduledMatches
            ->groupBy('tournament_date_id')
            ->map(function ($dateMatches) use ($confirmedDates): array {
                return [
                    'date' => $dateMatches->first()->tournamentDate,
                    'matches' => $dateMatches,
                    'is_provisional' => $dateMatches->contains(
                        fn (TournamentMatch $match): bool => ! ($confirmedDates[$match->tournament_category_id][$match->tournament_date_id] ?? false)
                    ),
                ];
            })
            ->sortBy(fn (array $group): string => $group['date']->date->format('Y-m-d'));

        return view('admin.schedule.index', [
            'tournament' => $tournament,
            'dateGroups' => $dateGroups,
            'unscheduledMatches' => $unscheduledMatches,
            'hasPools' => $tournament->categories()->whereHas('pools')->exists(),
            'hasMatches' => $matches->isNotEmpty(),
        ]);
    }

    /**
     * Generate the match schedule for the tournament.
     */
    public function store(Tournament $tournament, ScheduleGenerator $generator): RedirectResponse
    {
        if (! $tournament->categories()->whereHas('pools')->exists()) {
            return back()->with('error', 'Maak eerst de poule-indeling voordat je een wedstrijdschema genereert.');
        }

        try {
            $createdMatches = $generator->generateForTournament($tournament);
        } catch (DomainException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        if ($createdMatches === 0) {
            return back()->with('error', 'Er konden geen wedstrijden worden ingepland.');
        }

        return back()->with('status', 'Het wedstrijdschema is gegenereerd.');
    }

    /**
     * Publish the generated match schedule.
     */
    public function publish(Tournament $tournament): RedirectResponse
    {
        $matches = $tournament->matches()->get();

        if ($matches->isEmpty()) {
            return back()->with('error', 'Er is nog geen wedstrijdschema om te publiceren.');
        }

        if ($matches->contains(fn (TournamentMatch $match): bool => $match->tournament_date_id === null)) {
            return back()->with('error', 'Er zijn nog wedstrijden zonder datum. Voeg meer toernooidata toe en genereer het schema opnieuw.');
        }

        DB::transaction(function () use ($tournament, $matches): void {
            $matches->whereNull('published_at')->each(
                fn (TournamentMatch $match) => $match->update(['published_at' => now()])
            );

            $tournament->update(['schedule_published_at' => now()]);
        });

        return back()->with('status', 'Het wedstrijdschema is gepubliceerd.');
    }
}
