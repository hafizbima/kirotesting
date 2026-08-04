@extends('layouts.app')
@section('title', 'Klasemen - ' . $tournament->name)

@section('content')
<div class="space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <a href="{{ route('admin.tournaments.show', $tournament) }}" class="text-sm text-teal-600 hover:text-teal-700">← {{ $tournament->name }}</a>
            <h2 class="text-2xl font-bold text-gray-800 mt-1">Klasemen</h2>
            <p class="text-gray-500">{{ $tournament->name }} {{ $tournament->year }}</p>
        </div>
        <a href="{{ route('public.standings', $tournament) }}" target="_blank" class="btn-secondary text-xs">
            🔗 Link Publik
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        @if(count($standings) > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase w-12">Rank</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Main</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Menang</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Kalah</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Total Poin</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Poin Masuk</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Poin Kemasukan</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Selisih</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($standings as $rank => $row)
                    <tr class="{{ $rank === 0 ? 'bg-yellow-50' : ($rank === 1 ? 'bg-gray-50' : '') }} hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3 text-center">
                            @if($rank === 0)
                                <span class="text-yellow-500 font-bold text-lg">🥇</span>
                            @elseif($rank === 1)
                                <span class="text-gray-400 font-bold text-lg">🥈</span>
                            @elseif($rank === 2)
                                <span class="text-orange-400 font-bold text-lg">🥉</span>
                            @else
                                <span class="text-gray-500 font-medium">{{ $rank + 1 }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 font-semibold text-gray-800">{{ $row['participant']->name }}</td>
                        <td class="px-4 py-3 text-center text-gray-600">{{ $row['played'] }}</td>
                        <td class="px-4 py-3 text-center text-green-600 font-semibold">{{ $row['wins'] }}</td>
                        <td class="px-4 py-3 text-center text-red-500">{{ $row['losses'] }}</td>
                        <td class="px-4 py-3 text-center font-bold text-teal-600 text-lg">{{ $row['total_points'] }}</td>
                        <td class="px-4 py-3 text-center text-gray-600">{{ $row['points_scored'] }}</td>
                        <td class="px-4 py-3 text-center text-gray-600">{{ $row['points_conceded'] }}</td>
                        <td class="px-4 py-3 text-center font-semibold {{ $row['point_diff'] > 0 ? 'text-green-600' : ($row['point_diff'] < 0 ? 'text-red-500' : 'text-gray-500') }}">
                            {{ $row['point_diff'] > 0 ? '+' : '' }}{{ $row['point_diff'] }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-6 py-3 bg-gray-50 border-t text-xs text-gray-400">
            Urutan: Total Poin → Selisih Poin → Kemenangan
        </div>
        @else
        <div class="text-center py-12">
            <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
            </svg>
            <p class="mt-2 text-gray-400">Belum ada data klasemen. Selesaikan beberapa pertandingan terlebih dahulu.</p>
        </div>
        @endif
    </div>
</div>
@endsection
