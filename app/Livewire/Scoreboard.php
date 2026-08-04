<?php

namespace App\Livewire;

use App\Models\MatchScoreLog;
use App\Models\TournamentMatch;
use Livewire\Component;

class Scoreboard extends Component
{
    public int $matchId;
    public ?TournamentMatch $match = null;
    public int $scoreA = 0;
    public int $scoreB = 0;
    public bool $isFinished = false;
    public int $pointTarget = 40;
    public string $message = '';

    public function mount(int $matchId): void
    {
        $this->matchId = $matchId;
        $this->match = TournamentMatch::with(['tournament', 'participantA', 'participantB', 'winner'])
            ->findOrFail($matchId);

        $this->pointTarget = $this->match->tournament->point_target ?? 40;
        $this->scoreA = $this->match->score_a ?? 0;
        $this->scoreB = $this->match->score_b ?? 0;
        $this->isFinished = $this->match->status === 'finished';
    }

    public function incrementA(): void
    {
        if ($this->isFinished) return;

        $this->scoreA++;
        $this->logScore($this->match->participant_a_id, 1);
        $this->saveProgress();
        $this->checkFinished();
    }

    public function decrementA(): void
    {
        if ($this->isFinished) return;
        if ($this->scoreA <= 0) return;

        $this->scoreA--;
        $this->logScore($this->match->participant_a_id, -1);
        $this->saveProgress();
    }

    public function incrementB(): void
    {
        if ($this->isFinished) return;

        $this->scoreB++;
        $this->logScore($this->match->participant_b_id, 1);
        $this->saveProgress();
        $this->checkFinished();
    }

    public function decrementB(): void
    {
        if ($this->isFinished) return;
        if ($this->scoreB <= 0) return;

        $this->scoreB--;
        $this->logScore($this->match->participant_b_id, -1);
        $this->saveProgress();
    }

    public function saveProgress(): void
    {
        if ($this->isFinished) return;

        $this->match->update([
            'score_a' => $this->scoreA,
            'score_b' => $this->scoreB,
            'status'  => 'ongoing',
        ]);

        $this->match->refresh();
        $this->message = 'Skor tersimpan.';
    }

    public function finalize(): void
    {
        if ($this->isFinished) return;

        // Check that one side has reached point target
        if ($this->scoreA < $this->pointTarget && $this->scoreB < $this->pointTarget) {
            $this->message = 'Belum ada pemain yang mencapai target poin.';
            return;
        }

        $this->match->update([
            'score_a' => $this->scoreA,
            'score_b' => $this->scoreB,
        ]);

        $this->match->refresh();
        $this->match->finalize();
        $this->match->refresh();

        $this->isFinished = true;
        $this->message = 'Pertandingan selesai!';

        $this->dispatch('match-finished', matchId: $this->matchId);
    }

    protected function checkFinished(): void
    {
        if ($this->scoreA >= $this->pointTarget || $this->scoreB >= $this->pointTarget) {
            // Auto-notify but don't finalize yet — let the referee confirm
            $this->message = 'Skor mencapai target! Klik "Selesaikan Pertandingan" untuk mengakhiri.';
        }
    }

    protected function logScore(int $participantId, int $change): void
    {
        MatchScoreLog::create([
            'match_id'       => $this->matchId,
            'participant_id' => $participantId,
            'point_change'   => $change,
        ]);
    }

    public function render()
    {
        return view('livewire.scoreboard');
    }
}
