<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Participant extends Model
{
    use HasFactory;

    protected $fillable = [
        'tournament_id',
        'name',
    ];

    public function tournament(): BelongsTo
    {
        return $this->belongsTo(Tournament::class);
    }

    /**
     * All matches where this participant is player A.
     */
    public function matchesAsA(): HasMany
    {
        return $this->hasMany(TournamentMatch::class, 'participant_a_id');
    }

    /**
     * All matches where this participant is player B.
     */
    public function matchesAsB(): HasMany
    {
        return $this->hasMany(TournamentMatch::class, 'participant_b_id');
    }

    /**
     * All matches this participant has won.
     */
    public function wonMatches(): HasMany
    {
        return $this->hasMany(TournamentMatch::class, 'winner_id');
    }

    /**
     * Get all matches for this participant (both as A and B).
     */
    public function getAllMatchesQuery()
    {
        return TournamentMatch::where('participant_a_id', $this->id)
            ->orWhere('participant_b_id', $this->id);
    }
}
