<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreParticipantRequest;
use App\Imports\ParticipantsImport;
use App\Models\Participant;
use App\Models\Tournament;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class ParticipantController extends Controller
{
    public function index(Tournament $tournament): RedirectResponse
    {
        return redirect()->route('admin.tournaments.show', $tournament);
    }

    public function store(StoreParticipantRequest $request, Tournament $tournament): RedirectResponse
    {
        $tournament->participants()->create([
            'name' => $request->validated('name'),
        ]);

        return redirect()
            ->route('admin.tournaments.show', $tournament)
            ->with('success', 'Peserta berhasil ditambahkan.');
    }

    public function destroy(Tournament $tournament, Participant $participant): RedirectResponse
    {
        if ($participant->tournament_id !== $tournament->id) {
            abort(404);
        }

        $name = $participant->name;
        $participant->delete();

        return redirect()
            ->route('admin.tournaments.show', $tournament)
            ->with('success', "Peserta \"{$name}\" berhasil dihapus.");
    }

    public function importForm(Tournament $tournament): View
    {
        return view('admin.participants.import', compact('tournament'));
    }

    public function import(Request $request, Tournament $tournament): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:2048'],
        ], [
            'file.required' => 'File Excel wajib diunggah.',
            'file.mimes'    => 'File harus berformat xlsx, xls, atau csv.',
            'file.max'      => 'Ukuran file maksimal 2MB.',
        ]);

        try {
            Excel::import(new ParticipantsImport($tournament->id), $request->file('file'));

            return redirect()
                ->route('admin.tournaments.show', $tournament)
                ->with('success', 'Peserta berhasil diimpor dari Excel.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Gagal mengimpor file: ' . $e->getMessage());
        }
    }
}
