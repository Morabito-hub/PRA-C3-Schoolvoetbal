<?php

namespace App\Models;

use Database\Factories\TournamentCategoryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['tournament_id', 'name', 'players_per_side', 'field_size'])]
class TournamentCategory extends Model
{
    /** @use HasFactory<TournamentCategoryFactory> */
    use HasFactory;

    /**
     * The tournament the category belongs to.
     */
    public function tournament(): BelongsTo
    {
        return $this->belongsTo(Tournament::class);
    }

    /**
     * The teams registered for the category.
     */
    public function teams(): HasMany
    {
        return $this->hasMany(Team::class);
    }

    /**
     * The pools the category is divided into.
     */
    public function pools(): HasMany
    {
        return $this->hasMany(Pool::class);
    }

    /**
     * The tournament dates the category is planned on.
     */
    public function dates(): BelongsToMany
    {
        return $this->belongsToMany(TournamentDate::class, 'category_date_plans')
            ->using(CategoryDatePlan::class)
            ->withPivot('is_confirmed');
    }

    /**
     * The matches played in the category.
     */
    public function matches(): HasMany
    {
        return $this->hasMany(TournamentMatch::class);
    }
}
