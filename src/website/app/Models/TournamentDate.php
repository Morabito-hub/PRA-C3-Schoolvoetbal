<?php

namespace App\Models;

use Database\Factories\TournamentDateFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['tournament_id', 'date'])]
class TournamentDate extends Model
{
    /** @use HasFactory<TournamentDateFactory> */
    use HasFactory;

    /**
     * The tournament the date belongs to.
     */
    public function tournament(): BelongsTo
    {
        return $this->belongsTo(Tournament::class);
    }

    /**
     * The categories planned on the date.
     */
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(TournamentCategory::class, 'category_date_plans')
            ->using(CategoryDatePlan::class)
            ->withPivot('is_confirmed');
    }

    /**
     * The matches played on the date.
     */
    public function matches(): HasMany
    {
        return $this->hasMany(TournamentMatch::class);
    }

    /**
     * The available time slots for this date.
     */
    public function timeSlots(): HasMany
    {
        return $this->hasMany(TournamentTimeSlot::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }
}
