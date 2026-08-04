@extends('layouts.app')
@section('title', 'Dashboard Wasit')

@section('content')
<div class="space-y-4">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Pertandingan Saya</h2>
        <p class="text-gray-500">Selamat datang, {{ auth()->user()->name }}</p>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-3 gap-4">
        <div class="bg-white rounded-lg p-4 border text-center">
            <p class="text-2xl font-bold text-gray-800">{{ $matches->total() }}</p>
            <p class="text-sm text-gray-500">Total Ditugaskan</p>
        </div>
        <div class="bg-white rounded-lg p-4 border text-center">
            <p class="text-2xl font-bold text-orange-500">{{ $matches->where('status', 'ongoing')->count() + $matches->where('status', 'scheduled')->count() }}</p>
            <p class="text-sm text-gray-500">Belum Selesai</p>
        </div>
        <div class="bg-white rounded-lg p-4 border text-center">
            <p class="text-2xl font-bold text-green-600">{{ $matches->where('status', 'finished')->count() }}</p>
            <p class="text-sm text-gray-500">Selesai</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        @if($matches->count() > 0)
        <div class="divide-y divide-gray-100">
            @foreach($matches as $match)
            <div class="p-4 hover:bg-gray-50 transition-colors
                {{ $match->status === 'ongoing' ? 'border-l-4 border-yellow-400' : '' }}">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3">
                            <p class="text-xs text-gray-400">{{ $match->tournament->name }}</p>
                            <span class="badge {{ $match->status === 'ongoing' ? 'badge-yellow' : ($match->status === 'finished' ? 'badge-green' : 'badge-gray') }}">
                                {{ $match->status === 'scheduled' ? 'Terjadwal' : ($match->status === 'ongoing' ? 'Berlangsung' : 'Selesai') }}
                            </span>
                        </div>
                        <div class="flex items-center space-x-4 mt-2">
                            <span class="font-bold text-[#14B8A6] text-lg">{{ $match->participantA->name }}</span>
                            <div class="text-center">
                                @if($match->status !== 'scheduled')
                                    <span class="font-bold text-gray-700 text-lg">{{ $match->score_a ?? 0 }} – {{ $match->score_b ?? 0 }}</span>
                                @else
                                    <span class="text-gray-300 font-medium">VS</span>
                                @endif
                            </div>
                            <span class="font-bold text-[#F97316] text-lg">{{ $match->participantB->name }}</span>
                        </div>
                        @if($match->winner)
                        <p class="text-xs text-green-600 mt-1">🏆 Pemenang: {{ $match->winner->name }}</p>
                        @endif
                    </div>
                    <div class="ml-4 flex flex-col space-y-2">
                        @if($match->status !== 'finished')
                        <a href="{{ route('wasit.matches.scoreboard', $match) }}"
                           class="btn-primary text-xs whitespace-nowrap">
                            📊 Scoreboard
                        </a>
                        @else
                        <span class="text-xs text-gray-400">{{ $match->played_at?->format('d M Y') }}</span>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="px-6 py-4 border-t">
            {{ $matches->links() }}
        </div>
        @else
        <div class="text-center py-12">
            <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            <p class="mt-2 text-gray-400">Belum ada pertandingan yang ditugaskan.</p>
            <p class="text-sm text-gray-300">Admin akan menugaskan Anda ke pertandingan.</p>
        </div>
        @endif
    </div>
</div>
@endsection
