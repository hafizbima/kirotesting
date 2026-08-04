<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tournament;
use App\Models\TournamentMatch;
use App\Models\Participant;

class DashboardController extends Controller
{
    public function index()
    {
        $totalTournaments = Tournament::count();
        $totalMatches = TournamentMatch::count();
        $finishedMatches = TournamentMatch::where('status', 'finished')->count();
        $pendingMatches = TournamentMatch::where('status', '!=', 'finished')->count();
        $totalParticipants = Participant::count();

        // Top winner: participant with most wins
        $topWinner = Participant::withCount(['wonMatches' => function ($q) {
            $q->where('status', 'finished');
        }])
            ->orderByDesc('won_matches_count')
            ->first();

        // Top blowout: participant with most wins by 3 points (margin >= 5)
        $topBlowout = Participant::withCount(['wonMatches' => function ($q) {
            $q->where('status', 'finished')
              ->where('point_awarded', 3);
        }])
            ->orderByDesc('won_matches_count')
            ->first();

        // Tightest match: finished match with smallest score difference
        $tightestMatch = TournamentMatch::where('status', 'finished')
            ->whereNotNull('score_a')
            ->whereNotNull('score_b')
            ->with(['participantA', 'participantB'])
            ->get()
            ->sortBy(fn ($m) => abs($m->score_a - $m->score_b))
            ->first();

        $recentTournaments = Tournament::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalTournaments',
            'totalMatches',
            'finishedMatches',
            'pendingMatches',
            'totalParticipants',
            'topWinner',
            'topBlowout',
            'tightestMatch',
            'recentTournaments'
        ));
    }
}
