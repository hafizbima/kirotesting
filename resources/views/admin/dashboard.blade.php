@extends('layouts.app')
@section('title', 'Dashboard Admin')

@section('content')
<div class="space-y-6">
    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Turnamen</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $totalTournaments }}</p>
                </div>
                <div class="w-12 h-12 bg-teal-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Peserta</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $totalParticipants }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Pertandingan Selesai</p>
                    <p class="text-3xl font-bold text-green-600 mt-1">{{ $finishedMatches }}</p>
                    <p class="text-xs text-gray-400">dari {{ $totalMatches }} total</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Pertandingan Pending</p>
                    <p class="text-3xl font-bold text-orange-500 mt-1">{{ $pendingMatches }}</p>
                </div>
                <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Highlights --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Sorotan</h3>
            <div class="space-y-4">
                @if($topWinner)
                <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-green-200 rounded-full flex items-center justify-center">
                            <span class="text-sm font-bold text-green-700">🏆</span>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Pemenang Terbanyak</p>
                            <p class="font-semibold text-gray-800">{{ $topWinner->name }}</p>
                        </div>
                    </div>
                    <span class="text-xl font-bold text-green-600">{{ $topWinner->won_matches_count }} menang</span>
                </div>
                @endif

                @if($topBlowout)
                <div class="flex items-center justify-between p-3 bg-teal-50 rounded-lg">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-teal-200 rounded-full flex items-center justify-center">
                            <span class="text-sm font-bold text-teal-700">⚡</span>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Kemenangan Telak Terbanyak</p>
                            <p class="font-semibold text-gray-800">{{ $topBlowout->name }}</p>
                        </div>
                    </div>
                    <span class="text-xl font-bold text-teal-600">{{ $topBlowout->won_matches_count }}x telak</span>
                </div>
                @endif

                @if($tightestMatch)
                <div class="flex items-center justify-between p-3 bg-yellow-50 rounded-lg">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-yellow-200 rounded-full flex items-center justify-center">
                            <span class="text-sm font-bold text-yellow-700">🔥</span>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Pertandingan Paling Ketat</p>
                            <p class="font-semibold text-gray-800">
                                {{ $tightestMatch->participantA->name }} vs {{ $tightestMatch->participantB->name }}
                            </p>
                        </div>
                    </div>
                    <span class="text-xl font-bold text-yellow-600">{{ $tightestMatch->score_a }}-{{ $tightestMatch->score_b }}</span>
                </div>
                @endif

                @if(!$topWinner && !$topBlowout && !$tightestMatch)
                <p class="text-gray-400 text-center py-4">Belum ada data pertandingan selesai.</p>
                @endif
            </div>
        </div>

        {{-- Recent Tournaments --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Turnamen Terbaru</h3>
                <a href="{{ route('admin.tournaments.index') }}" class="text-sm text-teal-600 hover:text-teal-700">Lihat semua →</a>
            </div>
            <div class="space-y-3">
                @forelse($recentTournaments as $tournament)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div>
                        <p class="font-medium text-gray-800">{{ $tournament->name }}</p>
                        <p class="text-xs text-gray-500">{{ $tournament->year }}</p>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="badge {{ $tournament->status === 'ongoing' ? 'badge-blue' : ($tournament->status === 'finished' ? 'badge-green' : 'badge-gray') }}">
                            {{ ucfirst($tournament->status) }}
                        </span>
                        <a href="{{ route('admin.tournaments.show', $tournament) }}" class="text-teal-600 hover:text-teal-700">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                </div>
                @empty
                <p class="text-gray-400 text-center py-4">Belum ada turnamen.</p>
                @endforelse
            </div>
            <div class="mt-4">
                <a href="{{ route('admin.tournaments.create') }}" class="btn-primary w-full justify-center">
                    + Buat Turnamen Baru
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
