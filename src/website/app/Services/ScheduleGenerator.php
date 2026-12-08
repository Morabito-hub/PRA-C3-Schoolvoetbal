<?php

namespace App\Services;

use App\Models\MatchResult;
use App\Models\Pool;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\TournamentCategory;
use App\Models\TournamentDate;
use App\Models\TournamentMatch;
use DomainException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ScheduleGenerator
{
    /**
     * Generate the match schedule for the tournament.
     *
     * @return int The number of created matches.
     *
     * @throws DomainException When the schedule has already been published.
     */
    public function generateForTournament(Tournament $tournament): int
    {
        $categories = $tournament->categories()
            ->with(['pools.teams.schoolRegistration', 'dates'])
            ->orderBy('name')
            ->get();

        if ($categories->isEmpty()) {
            return 0;
        }

        $hasPublishedMatches = TournamentMatch::query()
            ->whereIn('tournament_category_id', $categories->pluck('id'))
            ->whereNotNull('published_at')
            ->exists();

        if ($hasPublishedMatches) {
            throw new DomainException('Het wedstrijdschema kan niet opnieuw worden gemaakt nadat het is gepubliceerd.');
        }

        $tournamentDates = $tournament->dates()->orderBy('date')->get();

        return DB::transaction(function () use ($categories, $tournamentDates): int {
            $this->removeExistingMatches($categories);

            $dateCursors = [];
            $createdMatches = 0;

            foreach ($categories as $category) {
                $availableDates = $this->availableDatesFor($category, $tournamentDates);

                foreach ($category->pools as $pool) {
                    $rounds = $this->roundRobinRounds($pool->teams);

                    foreach ($rounds as $round) {
                        $createdMatches += $this->scheduleRound(
                            $category,
                            $pool,
                            $round,
                            $availableDates,
                            $dateCursors,
                        );
                    }
                }
            }

            return $createdMatches;
        });
    }

    /**
     * Remove the existing matches and results for the categories.
     *
     * @param  Collection<int, TournamentCategory>  $categories
     */
    private function removeExistingMatches(Collection $categories): void
    {
        $matchIds = TournamentMatch::query()
            ->whereIn('tournament_category_id', $categories->pluck('id'))
            ->pluck('id');

        if ($matchIds->isEmpty()) {
            return;
        }

        MatchResult::query()->whereIn('match_id', $matchIds)->delete();
        TournamentMatch::query()->whereIn('id', $matchIds)->delete();
    }

    /**
     * Get the dates available for a category, confirmed dates first.
     *
     * @param  Collection<int, TournamentDate>  $tournamentDates
     * @return Collection<int, array{date: TournamentDate, is_confirmed: bool}>
     */
    private function availableDatesFor(TournamentCategory $category, Collection $tournamentDates): Collection
    {
        if ($category->dates->isNotEmpty()) {
            return $category->dates
                ->map(fn (TournamentDate $date): array => [
                    'date' => $date,
                    'is_confirmed' => (bool) $date->pivot->is_confirmed,
                ])
                ->sortBy(fn (array $item): string => ($item['is_confirmed'] ? '0' : '1').$item['date']->date->format('Y-m-d'))
                ->values();
        }

        return $tournamentDates
            ->map(fn (TournamentDate $date): array => [
                'date' => $date,
                'is_confirmed' => false,
            ])
            ->sortBy(fn (array $item): string => $item['date']->date->format('Y-m-d'))
            ->values();
    }

    /**
     * Build round-robin rounds for a collection of teams.
     *
     * @param  Collection<int, Team>  $teams
     * @return array<int, array<int, array{0: Team, 1: Team}>>
     */
    private function roundRobinRounds(Collection $teams): array
    {
        $teams = $teams->values();

        if ($teams->count() < 2) {
            return [];
        }

        $firstRound = $this->maximumDifferentSchoolMatching($teams);

        $pairs = [];

        for ($i = 0; $i < $teams->count(); $i++) {
            for ($j = $i + 1; $j < $teams->count(); $j++) {
                $pairs[] = [$teams[$i], $teams[$j]];
            }
        }

        $firstRoundKeys = [];

        foreach ($firstRound as $pair) {
            $firstRoundKeys[$pair[0]->id.'-'.$pair[1]->id] = true;
        }

        $remainingPairs = array_values(array_filter(
            $pairs,
            fn (array $pair): bool => ! isset($firstRoundKeys[$pair[0]->id.'-'.$pair[1]->id])
        ));

        usort($remainingPairs, function (array $a, array $b): int {
            $aSameSchool = $this->sameSchool($a[0], $a[1]);
            $bSameSchool = $this->sameSchool($b[0], $b[1]);

            if ($aSameSchool !== $bSameSchool) {
                return $aSameSchool ? 1 : -1;
            }

            return [$a[0]->id, $a[1]->id] <=> [$b[0]->id, $b[1]->id];
        });

        $rounds = $firstRound === [] ? [] : [$firstRound];

        foreach ($remainingPairs as $pair) {
            $assigned = false;

            foreach ($rounds as $index => $round) {
                if (! $this->roundContainsTeam($round, $pair[0]) && ! $this->roundContainsTeam($round, $pair[1])) {
                    $rounds[$index][] = $pair;
                    $assigned = true;
                    break;
                }
            }

            if (! $assigned) {
                $rounds[] = [$pair];
            }
        }

        return $rounds;
    }

    /**
     * Find the largest set of first-round pairs from different schools.
     *
     * @param  Collection<int, Team>  $teams
     * @return array<int, array{0: Team, 1: Team}>
     */
    private function maximumDifferentSchoolMatching(Collection $teams): array
    {
        $pairs = [];

        for ($i = 0; $i < $teams->count(); $i++) {
            for ($j = $i + 1; $j < $teams->count(); $j++) {
                if (! $this->sameSchool($teams[$i], $teams[$j])) {
                    $pairs[] = [$teams[$i], $teams[$j]];
                }
            }
        }

        usort($pairs, fn (array $a, array $b): int => [$a[0]->id, $a[1]->id] <=> [$b[0]->id, $b[1]->id]);

        $best = $this->greedyMatching($pairs);

        $this->searchMatching($pairs, 0, [], $best, intdiv($teams->count(), 2));

        return $best;
    }

    /**
     * Build a greedy matching from a list of pairs.
     *
     * @param  array<int, array{0: Team, 1: Team}>  $pairs
     * @return array<int, array{0: Team, 1: Team}>
     */
    private function greedyMatching(array $pairs): array
    {
        $matching = [];

        foreach ($pairs as $pair) {
            if (! $this->matchingContainsTeam($matching, $pair[0]) && ! $this->matchingContainsTeam($matching, $pair[1])) {
                $matching[] = $pair;
            }
        }

        return $matching;
    }

    /**
     * Search for a larger matching than the current best.
     *
     * @param  array<int, array{0: Team, 1: Team}>  $pairs
     * @param  array<int, array{0: Team, 1: Team}>  $current
     * @param  array<int, array{0: Team, 1: Team}>  $best
     */
    private function searchMatching(array $pairs, int $index, array $current, array &$best, int $maxMatches): void
    {
        if (count($current) > count($best)) {
            $best = $current;
        }

        if ($index >= count($pairs) || count($current) === $maxMatches) {
            return;
        }

        if (count($current) + (count($pairs) - $index) <= count($best)) {
            return;
        }

        [$first, $second] = $pairs[$index];

        if (! $this->matchingContainsTeam($current, $first) && ! $this->matchingContainsTeam($current, $second)) {
            $current[] = $pairs[$index];
            $this->searchMatching($pairs, $index + 1, $current, $best, $maxMatches);
            array_pop($current);
        }

        $this->searchMatching($pairs, $index + 1, $current, $best, $maxMatches);
    }

    /**
     * Determine whether a matching already contains a team.
     *
     * @param  array<int, array{0: Team, 1: Team}>  $matching
     */
    private function matchingContainsTeam(array $matching, Team $team): bool
    {
        foreach ($matching as $pair) {
            if ($pair[0]->id === $team->id || $pair[1]->id === $team->id) {
                return true;
            }
        }

        return false;
    }

    /**
     * Determine whether two teams belong to the same school.
     */
    private function sameSchool(Team $first, Team $second): bool
    {
        return $first->schoolRegistration->school_id === $second->schoolRegistration->school_id;
    }

    /**
     * Determine whether a round already contains a team.
     *
     * @param  array<int, array{0: Team, 1: Team}>  $round
     */
    private function roundContainsTeam(array $round, Team $team): bool
    {
        foreach ($round as $pair) {
            if ($pair[0]->id === $team->id || $pair[1]->id === $team->id) {
                return true;
            }
        }

        return false;
    }

    /**
     * Schedule a round of matches on the available dates.
     *
     * @param  array<int, array{0: Team, 1: Team}>  $round
     * @param  Collection<int, array{date: TournamentDate, is_confirmed: bool}>  $availableDates
     * @param  array<int, int>  $dateCursors
     */
    private function scheduleRound(
        TournamentCategory $category,
        Pool $pool,
        array $round,
        Collection $availableDates,
        array &$dateCursors,
    ): int {
        $fields = config('tournament.fields');
        $fieldCount = count($fields);
        $slotsNeeded = (int) ceil(count($round) / $fieldCount);

        foreach ($availableDates as $availableDate) {
            $date = $availableDate['date'];
            $timeSlots = $this->timeSlotsFor($date);
            $cursor = $dateCursors[$date->id] ?? 0;

            if ($cursor + $slotsNeeded > count($timeSlots)) {
                continue;
            }

            foreach ($round as $index => $pair) {
                $slotIndex = $cursor + intdiv($index, $fieldCount);
                $fieldIndex = $index % $fieldCount;

                TournamentMatch::create([
                    'tournament_category_id' => $category->id,
                    'pool_id' => $pool->id,
                    'tournament_date_id' => $date->id,
                    'home_team_id' => $pair[0]->id,
                    'away_team_id' => $pair[1]->id,
                    'starts_at' => $timeSlots[$slotIndex],
                    'field_name' => $fields[$fieldIndex],
                ]);
            }

            $dateCursors[$date->id] = $cursor + $slotsNeeded;

            return count($round);
        }

        foreach ($round as $pair) {
            TournamentMatch::create([
                'tournament_category_id' => $category->id,
                'pool_id' => $pool->id,
                'tournament_date_id' => null,
                'home_team_id' => $pair[0]->id,
                'away_team_id' => $pair[1]->id,
                'starts_at' => null,
                'field_name' => null,
            ]);
        }

        return count($round);
    }

    /**
     * Build the time slots for a tournament date.
     *
     * @return array<int, Carbon>
     */
    private function timeSlotsFor(TournamentDate $date): array
    {
        $start = Carbon::parse($date->date->format('Y-m-d').' '.config('tournament.day_start_time'));
        $end = Carbon::parse($date->date->format('Y-m-d').' '.config('tournament.day_end_time'));
        $duration = (int) config('tournament.match_duration_minutes');

        $slots = [];

        for ($time = $start->copy(); $time->lessThan($end); $time->addMinutes($duration)) {
            $slots[] = $time->copy();
        }

        return $slots;
    }
}
