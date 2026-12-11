<?php

namespace App\Models;

use Database\Factories\TeamFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable([
    'school_registration_id',
    'tournament_category_id',
    'tournament_time_slot_id',
    'name',
    'player_count',
])]
class Team extends Model
{
    /** @use HasFactory<TeamFactory> */
    use HasFactory;

    /**
     * The registration the team was submitted with.
     */
    public function schoolRegistration(): BelongsTo
    {
        return $this->belongsTo(SchoolRegistration::class);
    }

    /**
     * The category the team plays in.
     */
    public function tournamentCategory(): BelongsTo
    {
        return $this->belongsTo(TournamentCategory::class);
    }

    /**
     * The selected time slot for this team.
     */
    public function tournamentTimeSlot(): BelongsTo
    {
        return $this->belongsTo(TournamentTimeSlot::class);
    }

    /**
     * The pool the team is placed in.
     */
    public function pools(): BelongsToMany
    {
        return $this->belongsToMany(Pool::class, 'pool_teams');
    }
}
