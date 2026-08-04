<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tournament extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'year',
        'point_target',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'point_target' => 'integer',
        ];
    }

    public function participants(): HasMany
    {
        return $this->hasMany(Participant::class);
    }

    public function matches(): HasMany
    {
        return $this->hasMany(TournamentMatch::class);
    }

    /**
     * Generate round-robin schedule from all participants.
     * Inserts all unique pairings into matches table.
     */
    public function generateRoundRobin(): int
    {
        $participants = $this->participants()->pluck('id')->toArray();
        $count = count($participants);
        $created = 0;

        if ($count < 2) {
            return 0;
        }

        for ($i = 0; $i < $count; $i++) {
            for ($j = $i + 1; $j < $count; $j++) {
                // Skip if match already exists
                $exists = TournamentMatch::where('tournament_id', $this->id)
                    ->where(function ($q) use ($participants, $i, $j) {
                        $q->where(function ($q2) use ($participants, $i, $j) {
                            $q2->where('participant_a_id', $participants[$i])
                               ->where('participant_b_id', $participants[$j]);
                        })->orWhere(function ($q2) use ($participants, $i, $j) {
                            $q2->where('participant_a_id', $participants[$j])
                               ->where('participant_b_id', $participants[$i]);
                        });
                    })->exists();

                if (!$exists) {
                    TournamentMatch::create([
                        'tournament_id'    => $this->id,
                        'participant_a_id' => $participants[$i],
                        'participant_b_id' => $participants[$j],
                        'status'           => 'scheduled',
                    ]);
                    $created++;
                }
            }
        }

        // Update tournament status to ongoing if it was draft
        if ($this->status === 'draft' && $created > 0) {
            $this->update(['status' => 'ongoing']);
        }

        return $created;
    }

    public function getStatusBadgeColorAttribute(): string
    {
        return match ($this->status) {
            'draft'    => 'gray',
            'ongoing'  => 'blue',
            'finished' => 'green',
            default    => 'gray',
        };
    }
}
