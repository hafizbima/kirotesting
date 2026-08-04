<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTournamentRequest;
use App\Http\Requests\UpdateTournamentRequest;
use App\Models\Tournament;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TournamentController extends Controller
{
    public function index(): View
    {
        $tournaments = Tournament::withCount(['participants', 'matches'])
            ->latest()
            ->paginate(10);

        return view('admin.tournaments.index', compact('tournaments'));
    }

    public function create(): View
    {
        return view('admin.tournaments.create');
    }

    public function store(StoreTournamentRequest $request): RedirectResponse
    {
        $tournament = Tournament::create($request->validated());

        return redirect()
            ->route('admin.tournaments.show', $tournament)
            ->with('success', "Turnamen \"{$tournament->name}\" berhasil dibuat.");
    }

    public function show(Tournament $tournament): View
    {
        $tournament->load([
            'participants',
            'matches' => function ($q) {
                $q->with(['participantA', 'participantB', 'winner', 'referee'])
                  ->orderBy('status')
                  ->orderBy('created_at');
            },
        ]);

        $referees = \App\Models\User::where('role', 'wasit')->get();

        return view('admin.tournaments.show', compact('tournament', 'referees'));
    }

    public function edit(Tournament $tournament): View
    {
        return view('admin.tournaments.edit', compact('tournament'));
    }

    public function update(UpdateTournamentRequest $request, Tournament $tournament): RedirectResponse
    {
        $tournament->update($request->validated());

        return redirect()
            ->route('admin.tournaments.show', $tournament)
            ->with('success', 'Turnamen berhasil diperbarui.');
    }

    public function destroy(Tournament $tournament): RedirectResponse
    {
        $name = $tournament->name;
        $tournament->delete();

        return redirect()
            ->route('admin.tournaments.index')
            ->with('success', "Turnamen \"{$name}\" berhasil dihapus.");
    }

    public function generateSchedule(Tournament $tournament): RedirectResponse
    {
        $count = $tournament->participants()->count();

        if ($count < 2) {
            return redirect()
                ->route('admin.tournaments.show', $tournament)
                ->with('error', 'Minimal 2 peserta diperlukan untuk membuat jadwal.');
        }

        $created = $tournament->generateRoundRobin();

        return redirect()
            ->route('admin.tournaments.show', $tournament)
            ->with('success', "{$created} pertandingan berhasil dijadwalkan.");
    }
}
