<?php

namespace App\Models;

use Database\Factories\TournamentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

#[Fillable([
    'name',
    'tournament_year',
    'registration_opens_at',
    'registration_closes_at',
    'allow_late_registration',
    'schedule_published_at',
    'results_visible_until',
])]
class Tournament extends Model
{
    /** @use HasFactory<TournamentFactory> */
    use HasFactory;

    /**
     * The categories that teams can register for.
     */
    public function categories(): HasMany
    {
        return $this->hasMany(TournamentCategory::class);
    }

    /**
     * The dates on which the tournament is played.
     */
    public function dates(): HasMany
    {
        return $this->hasMany(TournamentDate::class);
    }

    /**
     * The registrations submitted for the tournament.
     */
    public function registrations(): HasMany
    {
        return $this->hasMany(SchoolRegistration::class);
    }

    /**
     * The matches played in the tournament.
     */
    public function matches(): HasManyThrough
    {
        return $this->hasManyThrough(TournamentMatch::class, TournamentCategory::class);
    }

    /**
     * Determine whether the registration period has ended.
     */
    public function isRegistrationClosed(): bool
    {
        return $this->registration_closes_at !== null
            && $this->registration_closes_at->isPast();
    }

    /**
     * Determine whether results and standings are still visible to visitors.
     */
    public function resultsAreVisible(): bool
    {
        return $this->results_visible_until === null
            || $this->results_visible_until->gte(today());
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'registration_opens_at' => 'datetime',
            'registration_closes_at' => 'datetime',
            'allow_late_registration' => 'boolean',
            'schedule_published_at' => 'datetime',
            'results_visible_until' => 'date',
        ];
    }
}
