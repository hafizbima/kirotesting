<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateMatchRequest;
use App\Models\Tournament;
use App\Models\TournamentMatch;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MatchController extends Controller
{
    public function index(Tournament $tournament): View
    {
        $matches = $tournament->matches()
            ->with(['participantA', 'participantB', 'winner', 'referee'])
            ->orderByRaw("CASE status WHEN 'ongoing' THEN 1 WHEN 'scheduled' THEN 2 WHEN 'finished' THEN 3 END")
            ->orderBy('created_at')
            ->paginate(20);

        $referees = User::where('role', 'wasit')->get();

        return view('admin.matches.index', compact('tournament', 'matches', 'referees'));
    }

    public function edit(Tournament $tournament, TournamentMatch $match): View
    {
        $match->load(['participantA', 'participantB', 'winner', 'referee']);
        $referees = User::where('role', 'wasit')->get();

        return view('admin.matches.edit', compact('tournament', 'match', 'referees'));
    }

    public function update(UpdateMatchRequest $request, Tournament $tournament, TournamentMatch $match): RedirectResponse
    {
        $validated = $request->validated();

        $match->update([
            'score_a'    => $validated['score_a'],
            'score_b'    => $validated['score_b'],
            'referee_id' => $validated['referee_id'] ?? $match->referee_id,
        ]);

        // If finalize flag is set, finalize the match
        if ($request->boolean('finalize')) {
            $match->refresh();
            $match->finalize();
        }

        return redirect()
            ->route('admin.tournaments.matches.index', $tournament)
            ->with('success', 'Data pertandingan berhasil diperbarui.');
    }

    public function assignReferee(Tournament $tournament, TournamentMatch $match): RedirectResponse
    {
        $validated = request()->validate([
            'referee_id' => ['required', 'exists:users,id'],
        ]);

        $match->update(['referee_id' => $validated['referee_id']]);

        return redirect()
            ->route('admin.tournaments.show', $tournament)
            ->with('success', 'Wasit berhasil ditugaskan.');
    }
}
