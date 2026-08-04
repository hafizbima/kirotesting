<div class="min-h-screen bg-gray-900 flex flex-col items-center justify-center p-4">
    {{-- Tournament & Match Info --}}
    <div class="text-center mb-6">
        <p class="text-gray-400 text-sm uppercase tracking-widest">{{ $match->tournament->name }} {{ $match->tournament->year }}</p>
        <p class="text-gray-300 text-xs mt-1">Target: {{ $pointTarget }} Poin</p>
    </div>

    {{-- Main Scoreboard --}}
    <div class="w-full max-w-4xl">
        <div class="grid grid-cols-3 gap-4 items-center">
            {{-- Player A --}}
            <div class="text-center">
                <h2 class="text-2xl font-bold text-[#14B8A6] mb-4 truncate">{{ $match->participantA->name }}</h2>
                <div class="relative inline-block">
                    <div class="text-[10rem] font-black leading-none tabular-nums
                        @if($isFinished && $match->winner_id === $match->participant_a_id) text-[#22C55E]
                        @elseif($scoreA >= $pointTarget) text-[#22C55E]
                        @elseif($scoreA >= $pointTarget - 1) text-[#FACC15]
                        @else text-[#14B8A6]
                        @endif
                        transition-colors duration-300">
                        {{ $scoreA }}
                    </div>
                    @if($scoreA >= $pointTarget - 1 && $scoreA < $pointTarget && !$isFinished)
                        <div class="absolute -top-2 -right-2 bg-yellow-400 text-yellow-900 text-xs font-bold px-2 py-1 rounded-full animate-pulse">
                            MATCH POINT!
                        </div>
                    @endif
                    @if($scoreA >= $pointTarget && !$isFinished)
                        <div class="absolute -top-2 -right-2 bg-green-400 text-green-900 text-xs font-bold px-2 py-1 rounded-full">
                            TARGET!
                        </div>
                    @endif
                </div>

                @if(!$isFinished)
                <div class="flex justify-center space-x-3 mt-6">
                    <button wire:click="decrementA"
                        class="w-14 h-14 bg-red-500 hover:bg-red-600 text-white rounded-full text-2xl font-bold shadow-lg transition-all active:scale-95 flex items-center justify-center">
                        −
                    </button>
                    <button wire:click="incrementA"
                        class="w-14 h-14 bg-[#14B8A6] hover:bg-teal-600 text-white rounded-full text-2xl font-bold shadow-lg transition-all active:scale-95 flex items-center justify-center">
                        +
                    </button>
                </div>
                @endif
            </div>

            {{-- Center --}}
            <div class="text-center">
                @if($isFinished)
                    <div class="text-green-400">
                        <svg class="mx-auto w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <p class="text-white font-bold text-xl mt-2">SELESAI</p>
                        @if($match->winner)
                        <p class="text-green-400 font-semibold mt-1">🏆 {{ $match->winner->name }}</p>
                        @endif
                    </div>
                @else
                    <div class="text-gray-500 text-4xl font-light">VS</div>
                    @if($message)
                    <div class="mt-4 bg-yellow-500/20 border border-yellow-500/30 rounded-lg px-3 py-2">
                        <p class="text-yellow-300 text-xs text-center">{{ $message }}</p>
                    </div>
                    @endif
                @endif
            </div>

            {{-- Player B --}}
            <div class="text-center">
                <h2 class="text-2xl font-bold text-[#F97316] mb-4 truncate">{{ $match->participantB->name }}</h2>
                <div class="relative inline-block">
                    <div class="text-[10rem] font-black leading-none tabular-nums
                        @if($isFinished && $match->winner_id === $match->participant_b_id) text-[#22C55E]
                        @elseif($scoreB >= $pointTarget) text-[#22C55E]
                        @elseif($scoreB >= $pointTarget - 1) text-[#FACC15]
                        @else text-[#F97316]
                        @endif
                        transition-colors duration-300">
                        {{ $scoreB }}
                    </div>
                    @if($scoreB >= $pointTarget - 1 && $scoreB < $pointTarget && !$isFinished)
                        <div class="absolute -top-2 -right-2 bg-yellow-400 text-yellow-900 text-xs font-bold px-2 py-1 rounded-full animate-pulse">
                            MATCH POINT!
                        </div>
                    @endif
                    @if($scoreB >= $pointTarget && !$isFinished)
                        <div class="absolute -top-2 -right-2 bg-green-400 text-green-900 text-xs font-bold px-2 py-1 rounded-full">
                            TARGET!
                        </div>
                    @endif
                </div>

                @if(!$isFinished)
                <div class="flex justify-center space-x-3 mt-6">
                    <button wire:click="decrementB"
                        class="w-14 h-14 bg-red-500 hover:bg-red-600 text-white rounded-full text-2xl font-bold shadow-lg transition-all active:scale-95 flex items-center justify-center">
                        −
                    </button>
                    <button wire:click="incrementB"
                        class="w-14 h-14 bg-[#F97316] hover:bg-orange-600 text-white rounded-full text-2xl font-bold shadow-lg transition-all active:scale-95 flex items-center justify-center">
                        +
                    </button>
                </div>
                @endif
            </div>
        </div>

        {{-- Finalize Button --}}
        @if(!$isFinished)
        <div class="mt-10 text-center">
            @php
                $canFinalize = $scoreA >= $pointTarget || $scoreB >= $pointTarget;
            @endphp
            <button wire:click="finalize"
                wire:confirm="Selesaikan pertandingan ini? Tindakan ini tidak dapat dibatalkan."
                @if(!$canFinalize) disabled @endif
                class="px-10 py-4 rounded-xl font-bold text-lg shadow-xl transition-all
                    {{ $canFinalize
                        ? 'bg-[#22C55E] hover:bg-green-600 text-white cursor-pointer active:scale-95'
                        : 'bg-gray-700 text-gray-500 cursor-not-allowed' }}">
                🏁 Selesaikan Pertandingan
            </button>
            @if(!$canFinalize)
            <p class="text-gray-500 text-sm mt-2">Tombol aktif saat salah satu pemain mencapai {{ $pointTarget }} poin</p>
            @endif
        </div>
        @endif

        {{-- Save Progress Indicator --}}
        @if(!$isFinished)
        <div class="mt-4 text-center">
            <button wire:click="saveProgress" class="text-gray-500 hover:text-gray-300 text-sm underline">
                💾 Simpan Progress
            </button>
        </div>
        @endif
    </div>

    {{-- Loading indicator --}}
    <div wire:loading class="fixed inset-0 bg-black/30 flex items-center justify-center z-50">
        <div class="bg-gray-800 rounded-lg px-6 py-3 text-white flex items-center space-x-3">
            <svg class="animate-spin h-5 w-5 text-teal-400" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <span>Menyimpan...</span>
        </div>
    </div>

    {{-- Back link --}}
    <div class="mt-8">
        <a href="{{ route('wasit.dashboard') }}" class="text-gray-600 hover:text-gray-400 text-sm">← Kembali ke Dashboard</a>
    </div>
</div>
