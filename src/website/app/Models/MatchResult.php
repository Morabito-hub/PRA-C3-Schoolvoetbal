<?php

namespace App\Models;

use Database\Factories\MatchResultFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'match_id',
    'home_score',
    'away_score',
    'no_show_team_id',
    'recorded_by_user_id',
    'recorded_at',
])]
class MatchResult extends Model
{
    /** @use HasFactory<MatchResultFactory> */
    use HasFactory;

    /**
     * The name of the "created at" column.
     *
     * The results table only tracks when a result was last updated.
     *
     * @var string|null
     */
    public const CREATED_AT = null;

    /**
     * The match the result belongs to.
     */
    public function match(): BelongsTo
    {
        return $this->belongsTo(TournamentMatch::class, 'match_id');
    }

    /**
     * The team that did not show up, if any.
     */
    public function noShowTeam(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'no_show_team_id');
    }

    /**
     * The user who recorded the result.
     */
    public function recordedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by_user_id');
    }

    /**
     * Determine whether the result was caused by a no-show.
     */
    public function isNoShow(): bool
    {
        return $this->no_show_team_id !== null;
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'recorded_at' => 'datetime',
        ];
    }
}
