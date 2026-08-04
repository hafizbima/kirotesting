<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class TournamentMatch extends Model
{
    use HasFactory;

    protected $table = 'matches';

    protected $fillable = [
        'tournament_id',
        'participant_a_id',
        'participant_b_id',
        'score_a',
        'score_b',
        'winner_id',
        'point_awarded',
        'status',
        'referee_id',
        'played_at',
    ];

    protected function casts(): array
    {
        return [
            'score_a'      => 'integer',
            'score_b'      => 'integer',
            'point_awarded' => 'integer',
            'played_at'    => 'datetime',
        ];
    }

    public function tournament(): BelongsTo
    {
        return $this->belongsTo(Tournament::class);
    }

    public function participantA(): BelongsTo
    {
        return $this->belongsTo(Participant::class, 'participant_a_id');
    }

    public function participantB(): BelongsTo
    {
        return $this->belongsTo(Participant::class, 'participant_b_id');
    }

    public function winner(): BelongsTo
    {
        return $this->belongsTo(Participant::class, 'winner_id');
    }

    public function referee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'referee_id');
    }

    /**
     * Calculate winner and points based on scores.
     * Point system (sesuai aturan turnamen):
     *   - Pemenang menang normal (skor kalah >= 20)  → +2 poin klasemen
     *   - Pemenang menang telak  (skor kalah < 20)   → +3 poin klasemen
     *
     * @return array{winner_id: int|null, point_awarded: int}
     */
    public function calculatePoints(int $scoreA, int $scoreB): array
    {
        if ($scoreA === $scoreB) {
            return ['winner_id' => null, 'point_awarded' => 0];
        }

        if ($scoreA > $scoreB) {
            $winnerId  = $this->participant_a_id;
            $loserScore = $scoreB;
        } else {
            $winnerId  = $this->participant_b_id;
            $loserScore = $scoreA;
        }

        // Kemenangan telak: skor lawan < 20 → +3, normal → +2
        $pointAwarded = $loserScore < 20 ? 3 : 2;

        return [
            'winner_id'     => $winnerId,
            'point_awarded' => $pointAwarded,
        ];
    }

    /**
     * Finalize the match: set winner, point_awarded, status, played_at.
     */
    public function finalize(): void
    {
        $scoreA = $this->score_a ?? 0;
        $scoreB = $this->score_b ?? 0;

        $result = $this->calculatePoints($scoreA, $scoreB);

        $this->update([
            'winner_id'    => $result['winner_id'],
            'point_awarded' => $result['point_awarded'],
            'status'        => 'finished',
            'played_at'     => Carbon::now(),
        ]);

        // Check if all matches in tournament are finished
        $tournament = $this->tournament;
        $allFinished = $tournament->matches()
            ->where('status', '!=', 'finished')
            ->doesntExist();

        if ($allFinished) {
            $tournament->update(['status' => 'finished']);
        }
    }

    public function getStatusBadgeColorAttribute(): string
    {
        return match ($this->status) {
            'scheduled' => 'gray',
            'ongoing'   => 'yellow',
            'finished'  => 'green',
            default     => 'gray',
        };
    }
}
