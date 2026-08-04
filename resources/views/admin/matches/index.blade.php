@extends('layouts.app')
@section('title', 'Jadwal Pertandingan')

@section('content')
<div class="space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <a href="{{ route('admin.tournaments.show', $tournament) }}" class="text-sm text-teal-600 hover:text-teal-700">← {{ $tournament->name }}</a>
            <h2 class="text-2xl font-bold text-gray-800 mt-1">Jadwal Pertandingan</h2>
        </div>
        <div class="flex space-x-2">
            <a href="{{ route('admin.tournaments.standings', $tournament) }}" class="btn-secondary text-xs">🏆 Klasemen</a>
        </div>
    </div>

    {{-- Filter status badges --}}
    <div class="flex flex-wrap gap-2 text-sm">
        <span class="badge-gray badge">Terjadwal: {{ $matches->where('status', 'scheduled')->count() }}</span>
        <span class="badge-yellow badge">Berlangsung: {{ $matches->where('status', 'ongoing')->count() }}</span>
        <span class="badge-green badge">Selesai: {{ $matches->where('status', 'finished')->count() }}</span>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        @if($matches->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Peserta A</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Skor</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Peserta B</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Wasit</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($matches as $i => $match)
                    <tr class="hover:bg-gray-50
                        {{ $match->status === 'ongoing' ? 'bg-yellow-50' : ($match->status === 'finished' ? '' : '') }}">
                        <td class="px-4 py-3 text-gray-500 text-sm">{{ $matches->firstItem() + $i }}</td>
                        <td class="px-4 py-3">
                            <span class="font-semibold text-[#14B8A6]">{{ $match->participantA->name }}</span>
                            @if($match->winner_id === $match->participant_a_id)
                                <span class="ml-1 text-xs text-green-600 font-medium">✓ Menang</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center font-bold text-gray-700">
                            @if($match->status !== 'scheduled')
                                {{ $match->score_a ?? '-' }} – {{ $match->score_b ?? '-' }}
                            @else
                                <span class="text-gray-300">VS</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <span class="font-semibold text-[#F97316]">{{ $match->participantB->name }}</span>
                            @if($match->winner_id === $match->participant_b_id)
                                <span class="ml-1 text-xs text-green-600 font-medium">✓ Menang</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">
                            {{ $match->referee?->name ?? '—' }}
                        </td>
                        <td class="px-4 py-3">
                            <span class="badge {{ $match->status === 'ongoing' ? 'badge-yellow' : ($match->status === 'finished' ? 'badge-green' : 'badge-gray') }}">
                                {{ $match->status === 'scheduled' ? 'Terjadwal' : ($match->status === 'ongoing' ? 'Berlangsung' : 'Selesai') }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="flex items-center justify-end space-x-2">
                                <a href="{{ route('admin.tournaments.matches.edit', [$tournament, $match]) }}"
                                   class="text-blue-600 hover:text-blue-700 text-sm">Edit</a>
                                @if($match->referee)
                                <a href="{{ route('wasit.matches.scoreboard', $match) }}"
                                   class="text-teal-600 hover:text-teal-700 text-sm" target="_blank">Scoreboard</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t">
            {{ $matches->links() }}
        </div>
        @else
        <div class="text-center py-12">
            <p class="text-gray-400">Belum ada jadwal pertandingan.</p>
            <a href="{{ route('admin.tournaments.show', $tournament) }}" class="mt-3 btn-primary inline-flex">Generate Jadwal</a>
        </div>
        @endif
    </div>
</div>
@endsection
