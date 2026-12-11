<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'tournament_date_id',
    'name',
    'starts_at',
    'ends_at',
    'max_schools',
])]
class TournamentTimeSlot extends Model
{
    public function tournamentDate(): BelongsTo
    {
        return $this->belongsTo(TournamentDate::class);
    }

    public function teams(): HasMany
    {
        return $this->hasMany(Team::class);
    }
}
