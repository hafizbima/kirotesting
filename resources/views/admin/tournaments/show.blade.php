@extends('layouts.app')
@section('title', $tournament->name)

@section('content')
<div class="space-y-6" x-data="{ activeTab: 'participants' }">
    {{-- Header --}}
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <a href="{{ route('admin.tournaments.index') }}" class="text-sm text-teal-600 hover:text-teal-700">← Kembali</a>
            <div class="flex items-center space-x-3 mt-1">
                <h2 class="text-2xl font-bold text-gray-800">{{ $tournament->name }}</h2>
                <span class="badge {{ $tournament->status === 'ongoing' ? 'badge-blue' : ($tournament->status === 'finished' ? 'badge-green' : 'badge-gray') }}">
                    {{ $tournament->status === 'draft' ? 'Draft' : ($tournament->status === 'ongoing' ? 'Berlangsung' : 'Selesai') }}
                </span>
            </div>
            <p class="text-gray-500 mt-1">Tahun {{ $tournament->year }} · Target Poin: {{ $tournament->point_target }}</p>
        </div>
        <div class="flex items-center space-x-2">
            <a href="{{ route('admin.tournaments.edit', $tournament) }}" class="btn-secondary">Edit</a>
            @if($tournament->status !== 'finished')
            <form action="{{ route('admin.tournaments.generate-schedule', $tournament) }}" method="POST"
                  onsubmit="return confirm('Generate jadwal round-robin? Ini akan membuat semua kombinasi pertandingan dari peserta yang ada.')">
                @csrf
                <button type="submit" class="btn-primary">⚡ Generate Jadwal</button>
            </form>
            @endif
        </div>
    </div>

    {{-- Stats Bar --}}
    <div class="grid grid-cols-3 gap-4">
        <div class="bg-white rounded-lg p-4 border text-center">
            <p class="text-2xl font-bold text-gray-800">{{ $tournament->participants->count() }}</p>
            <p class="text-sm text-gray-500">Peserta</p>
        </div>
        <div class="bg-white rounded-lg p-4 border text-center">
            <p class="text-2xl font-bold text-green-600">{{ $tournament->matches->where('status', 'finished')->count() }}</p>
            <p class="text-sm text-gray-500">Selesai</p>
        </div>
        <div class="bg-white rounded-lg p-4 border text-center">
            <p class="text-2xl font-bold text-orange-500">{{ $tournament->matches->where('status', '!=', 'finished')->count() }}</p>
            <p class="text-sm text-gray-500">Sisa</p>
        </div>
    </div>

    {{-- Tabs --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100">
        <div class="border-b">
            <nav class="flex space-x-1 px-4" aria-label="Tabs">
                <button @click="activeTab = 'participants'"
                    :class="activeTab === 'participants' ? 'border-teal-500 text-teal-600' : 'border-transparent text-gray-500 hover:text-gray-700'"
                    class="border-b-2 py-3 px-4 text-sm font-medium transition-colors">
                    Peserta ({{ $tournament->participants->count() }})
                </button>
                <button @click="activeTab = 'matches'"
                    :class="activeTab === 'matches' ? 'border-teal-500 text-teal-600' : 'border-transparent text-gray-500 hover:text-gray-700'"
                    class="border-b-2 py-3 px-4 text-sm font-medium transition-colors">
                    Jadwal ({{ $tournament->matches->count() }})
                </button>
                <button @click="activeTab = 'standings'"
                    :class="activeTab === 'standings' ? 'border-teal-500 text-teal-600' : 'border-transparent text-gray-500 hover:text-gray-700'"
                    class="border-b-2 py-3 px-4 text-sm font-medium transition-colors">
                    Klasemen
                </button>
            </nav>
        </div>

        {{-- Participants Tab --}}
        <div x-show="activeTab === 'participants'" class="p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Daftar Peserta</h3>
                <div class="flex space-x-2">
                    <a href="{{ route('admin.tournaments.participants.import-form', $tournament) }}" class="btn-secondary text-xs">
                        📥 Import Excel
                    </a>
                </div>
            </div>

            {{-- Add Participant Form --}}
            @if($tournament->status !== 'finished')
            <form action="{{ route('admin.tournaments.participants.store', $tournament) }}" method="POST" class="flex gap-2 mb-4">
                @csrf
                <input type="text" name="name" placeholder="Nama peserta baru..." required
                    class="flex-1 border-gray-300 rounded-lg shadow-sm focus:border-teal-500 focus:ring-teal-500 text-sm">
                <button type="submit" class="btn-primary text-xs whitespace-nowrap">+ Tambah</button>
            </form>
            @endif

            {{-- Participants List --}}
            @if($tournament->participants->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                            <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($tournament->participants as $i => $participant)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-2 text-gray-500 text-sm">{{ $i + 1 }}</td>
                            <td class="px-4 py-2 font-medium text-gray-800">{{ $participant->name }}</td>
                            <td class="px-4 py-2 text-right">
                                @if($tournament->status !== 'finished')
                                <form action="{{ route('admin.tournaments.participants.destroy', [$tournament, $participant]) }}"
                                      method="POST" onsubmit="return confirm('Hapus peserta ini?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 text-sm">Hapus</button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <p class="text-center text-gray-400 py-8">Belum ada peserta. Tambahkan peserta atau import dari Excel.</p>
            @endif
        </div>

        {{-- Matches Tab --}}
        <div x-show="activeTab === 'matches'" class="p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Jadwal Pertandingan</h3>
                @if($tournament->matches->count() > 0)
                <a href="{{ route('admin.tournaments.matches.index', $tournament) }}" class="btn-secondary text-xs">Lihat Semua</a>
                @endif
            </div>

            @if($tournament->matches->count() > 0)
            <div class="space-y-2">
                @foreach($tournament->matches->take(10) as $match)
                <div class="flex items-center justify-between p-3 rounded-lg border
                    {{ $match->status === 'ongoing' ? 'bg-yellow-50 border-yellow-200' : ($match->status === 'finished' ? 'bg-green-50 border-green-200' : 'bg-gray-50 border-gray-200') }}">
                    <div class="flex items-center space-x-4 flex-1">
                        <div class="text-right flex-1">
                            <span class="font-semibold text-[#14B8A6]">{{ $match->participantA->name }}</span>
                        </div>
                        <div class="text-center px-3">
                            @if($match->status === 'finished')
                                <span class="font-bold text-lg">{{ $match->score_a }} - {{ $match->score_b }}</span>
                            @else
                                <span class="text-gray-400 font-medium">VS</span>
                            @endif
                        </div>
                        <div class="flex-1">
                            <span class="font-semibold text-[#F97316]">{{ $match->participantB->name }}</span>
                        </div>
                    </div>
                    <div class="flex items-center space-x-3 ml-4">
                        <span class="badge {{ $match->status === 'ongoing' ? 'badge-yellow' : ($match->status === 'finished' ? 'badge-green' : 'badge-gray') }}">
                            {{ $match->status === 'scheduled' ? 'Terjadwal' : ($match->status === 'ongoing' ? 'Berlangsung' : 'Selesai') }}
                        </span>
                        @if($match->status !== 'finished')
                        <a href="{{ route('admin.tournaments.matches.edit', [$tournament, $match]) }}" class="text-xs text-blue-600 hover:text-blue-700">Edit</a>
                        @endif
                    </div>
                </div>
                @endforeach
                @if($tournament->matches->count() > 10)
                <p class="text-center text-sm text-gray-500 pt-2">... dan {{ $tournament->matches->count() - 10 }} pertandingan lainnya</p>
                @endif
            </div>
            @else
            <div class="text-center py-8">
                <p class="text-gray-400">Belum ada jadwal. Klik "Generate Jadwal" untuk membuat jadwal round-robin otomatis.</p>
            </div>
            @endif
        </div>

        {{-- Standings Tab --}}
        <div x-show="activeTab === 'standings'" class="p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Klasemen</h3>
                <a href="{{ route('admin.tournaments.standings', $tournament) }}" class="btn-secondary text-xs">Lihat Penuh</a>
            </div>
            <p class="text-sm text-gray-500 mb-4">Klik "Lihat Penuh" untuk melihat klasemen lengkap.</p>
            <a href="{{ route('public.standings', $tournament) }}" target="_blank" class="text-sm text-teal-600 hover:text-teal-700">
                🔗 Link Klasemen Publik
            </a>
        </div>
    </div>
</div>
@endsection
