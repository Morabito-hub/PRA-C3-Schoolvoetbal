<?php

namespace App\Models;

use Database\Factories\SchoolRegistrationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'school_id',
    'tournament_id',
    'status',
    'registered_at',
    'contact_name',
    'contact_email',
    'contact_phone',
    'referee_name',
    'referee_contact',
])]
class SchoolRegistration extends Model
{
    /** @use HasFactory<SchoolRegistrationFactory> */
    use HasFactory;

    /**
     * The school that submitted the registration.
     */
    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    /**
     * The tournament the school registered for.
     */
    public function tournament(): BelongsTo
    {
        return $this->belongsTo(Tournament::class);
    }

    /**
     * The teams submitted with the registration.
     */
    public function teams(): HasMany
    {
        return $this->hasMany(Team::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'registered_at' => 'datetime',
        ];
    }
}
