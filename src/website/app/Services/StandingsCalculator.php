<?php

namespace App\Services;

use App\Models\Pool;
use App\Models\Team;
use Illuminate\Support\Collection;

class StandingsCalculator
{
    /**
     * Calculate the standings of a pool based on the recorded results.
     *
     * @return Collection<int, array{
     *     team: Team,
     *     played: int,
     *     won: int,
     *     drawn: int,
     *     lost: int,
     *     goals_for: int,
     *     goals_against: int,
     *     goal_difference: int,
     *     points: int,
     * }>
     */
    public function forPool(Pool $pool): Collection
    {
        $rows = [];

        foreach ($pool->teams()->with('schoolRegistration.school')->orderBy('name')->get() as $team) {
            $rows[$team->id] = [
                'team' => $team,
                'played' => 0,
                'won' => 0,
                'drawn' => 0,
                'lost' => 0,
                'goals_for' => 0,
                'goals_against' => 0,
                'goal_difference' => 0,
                'points' => 0,
            ];
        }

        foreach ($pool->matches()->with('result')->get() as $match) {
            $result = $match->result;

            if ($result === null) {
                continue;
            }

            $homeId = $match->home_team_id;
            $awayId = $match->away_team_id;

            if (! isset($rows[$homeId], $rows[$awayId])) {
                continue;
            }

            $homeScore = (int) $result->home_score;
            $awayScore = (int) $result->away_score;

            $rows[$homeId]['played']++;
            $rows[$awayId]['played']++;
            $rows[$homeId]['goals_for'] += $homeScore;
            $rows[$homeId]['goals_against'] += $awayScore;
            $rows[$awayId]['goals_for'] += $awayScore;
            $rows[$awayId]['goals_against'] += $homeScore;

            if ($homeScore > $awayScore) {
                $rows[$homeId]['won']++;
                $rows[$homeId]['points'] += 3;
                $rows[$awayId]['lost']++;
            } elseif ($homeScore < $awayScore) {
                $rows[$awayId]['won']++;
                $rows[$awayId]['points'] += 3;
                $rows[$homeId]['lost']++;
            } else {
                $rows[$homeId]['drawn']++;
                $rows[$awayId]['drawn']++;
                $rows[$homeId]['points']++;
                $rows[$awayId]['points']++;
            }
        }

        return collect($rows)
            ->map(function (array $row): array {
                $row['goal_difference'] = $row['goals_for'] - $row['goals_against'];

                return $row;
            })
            ->sort(function (array $a, array $b): int {
                $comparison = [$b['points'], $b['goal_difference'], $b['goals_for']]
                    <=> [$a['points'], $a['goal_difference'], $a['goals_for']];

                if ($comparison !== 0) {
                    return $comparison;
                }

                return strcmp(
                    $a['team']->name.' '.$a['team']->schoolRegistration->school->name,
                    $b['team']->name.' '.$b['team']->schoolRegistration->school->name,
                );
            })
            ->values();
    }
}
