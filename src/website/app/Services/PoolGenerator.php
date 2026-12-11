<?php

namespace App\Services;

use App\Models\Pool;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\TournamentCategory;
use App\Models\TournamentMatch;
use DomainException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PoolGenerator
{
    /**
     * The maximum number of teams a pool should contain.
     */
    public const MAX_TEAMS_PER_POOL = 4;

    /**
     * Divide every category of the tournament into pools.
     *
     * @return int The number of created pools.
     */
    public function generateForTournament(Tournament $tournament): int
    {
        $categories = $tournament->categories()->orderBy('name')->get();

        $hasPublishedPools = Pool::query()
            ->whereIn('tournament_category_id', $categories->pluck('id'))
            ->whereNotNull('published_at')
            ->exists();

        if ($hasPublishedPools) {
            throw new DomainException('De poule-indeling van een gepubliceerde categorie kan niet opnieuw worden gemaakt.');
        }

        $hasPublishedMatches = TournamentMatch::query()
            ->whereIn('tournament_category_id', $categories->pluck('id'))
            ->whereNotNull('published_at')
            ->exists();

        if ($hasPublishedMatches) {
            throw new DomainException('De poule-indeling kan niet opnieuw worden gemaakt nadat het wedstrijdschema is gepubliceerd.');
        }

        return DB::transaction(function () use ($categories): int {
            $createdPools = 0;

            foreach ($categories as $category) {
                $createdPools += $this->generateForCategory($category);
            }

            return $createdPools;
        });
    }

    /**
     * Divide the teams of a category into pools.
     *
     * @return int The number of created pools.
     *
     * @throws DomainException When the category already has published pools.
     */
    public function generateForCategory(TournamentCategory $category): int
    {
        if ($category->pools()->whereNotNull('published_at')->exists()) {
            throw new DomainException('De poule-indeling van een gepubliceerde categorie kan niet opnieuw worden gemaakt.');
        }

        if ($category->matches()->whereNotNull('published_at')->exists()) {
            throw new DomainException('De poule-indeling kan niet opnieuw worden gemaakt nadat het wedstrijdschema is gepubliceerd.');
        }

        $teams = $category->teams()
            ->with('schoolRegistration')
            ->orderBy('id')
            ->get();

        if ($teams->isEmpty()) {
            return 0;
        }

        $teamsBySchool = $teams->groupBy(
            fn (Team $team): int => $team->schoolRegistration->school_id
        );

        $poolCount = $this->poolCountFor(
            $teams->count(),
            $teamsBySchool->max(fn (Collection $schoolTeams): int => $schoolTeams->count()),
            $teamsBySchool->count(),
        );

        return DB::transaction(function () use ($category, $teams, $poolCount): int {
            $this->removeExistingPools($category);

            $pools = collect(range(0, $poolCount - 1))
                ->map(fn (int $index): Pool => $category->pools()->create([
                    'name' => $this->poolName($index),
                ]));

            $this->assignTeams($teams, $pools);

            return $pools->count();
        });
    }

    /**
     * Determine how many pools a number of teams should be divided into.
     *
     * The number of pools is based on the number of teams, but is raised when
     * needed so teams from the same school can be spread across different pools.
     * At least two teams are kept per pool so that matches can be played.
     */
    public function poolCountFor(int $teamCount, int $maxTeamsPerSchool = 1, int $schoolCount = 1): int
    {
        if ($teamCount < 1) {
            return 0;
        }

        $bySize = max(1, (int) ceil($teamCount / self::MAX_TEAMS_PER_POOL));

        if ($schoolCount < 2) {
            return $bySize;
        }

        $bySchool = min($maxTeamsPerSchool, intdiv($teamCount, 2));

        return max($bySize, $bySchool);
    }

    /**
     * Remove the existing pools, their matches, and their team assignments.
     */
    private function removeExistingPools(TournamentCategory $category): void
    {
        $category->matches()->get()->each(function (TournamentMatch $match): void {
            $match->result()->delete();
            $match->delete();
        });

        $category->pools()->with('teams')->get()->each(function (Pool $pool): void {
            $pool->teams()->detach();
            $pool->delete();
        });
    }

    /**
     * Assign teams to pools, spreading teams from the same school.
     *
     * @param  Collection<int, Team>  $teams
     * @param  Collection<int, Pool>  $pools
     */
    private function assignTeams(Collection $teams, Collection $pools): void
    {
        /** @var array<int, int> $poolSizes */
        $poolSizes = [];

        /** @var array<int, array<int, int>> $poolSchoolIds */
        $poolSchoolIds = [];

        foreach ($pools as $pool) {
            $poolSizes[$pool->id] = 0;
            $poolSchoolIds[$pool->id] = [];
        }

        $teamsBySchool = $teams
            ->groupBy(fn (Team $team): int => $team->schoolRegistration->school_id)
            ->sortByDesc(fn (Collection $schoolTeams): int => $schoolTeams->count());

        foreach ($teamsBySchool as $schoolTeams) {
            foreach ($schoolTeams as $team) {
                $schoolId = $team->schoolRegistration->school_id;

                $candidates = $pools->reject(
                    fn (Pool $pool): bool => in_array($schoolId, $poolSchoolIds[$pool->id], true)
                );

                if ($candidates->isEmpty()) {
                    $candidates = $pools;
                }

                $pool = $candidates
                    ->sortBy(fn (Pool $pool): int => $poolSizes[$pool->id])
                    ->first();

                $pool->teams()->attach($team);
                $poolSizes[$pool->id]++;
                $poolSchoolIds[$pool->id][] = $schoolId;
            }
        }
    }

    /**
     * Get the display name for a pool at the given index.
     */
    private function poolName(int $index): string
    {
        return 'Poule '.chr(65 + $index);
    }
}
