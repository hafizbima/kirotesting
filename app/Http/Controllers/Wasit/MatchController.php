<?php

namespace App\Http\Controllers\Wasit;

use App\Http\Controllers\Controller;
use App\Models\TournamentMatch;
use Illuminate\View\View;

class MatchController extends Controller
{
    public function index(): View
    {
        $matches = TournamentMatch::where('referee_id', auth()->id())
            ->with(['tournament', 'participantA', 'participantB', 'winner'])
            ->orderByRaw("CASE status WHEN 'ongoing' THEN 1 WHEN 'scheduled' THEN 2 WHEN 'finished' THEN 3 END")
            ->orderBy('created_at')
            ->paginate(20);

        return view('wasit.dashboard', compact('matches'));
    }

    public function scoreboard(TournamentMatch $match): View
    {
        // Ensure the referee can only access their assigned matches
        if ($match->referee_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403, 'Anda tidak ditugaskan pada pertandingan ini.');
        }

        $match->load(['tournament', 'participantA', 'participantB', 'winner']);

        return view('wasit.scoreboard', compact('match'));
    }
}
