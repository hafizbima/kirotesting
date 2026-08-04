@extends('layouts.app')
@section('title', 'Edit Pertandingan')

@section('content')
<div class="max-w-xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('admin.tournaments.matches.index', $tournament) }}" class="text-sm text-teal-600 hover:text-teal-700">← Kembali ke Jadwal</a>
        <h2 class="text-2xl font-bold text-gray-800 mt-2">Edit Pertandingan</h2>
    </div>

    {{-- Match Info --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 mb-6">
        <div class="flex items-center justify-between">
            <div class="text-center flex-1">
                <p class="text-xl font-bold text-[#14B8A6]">{{ $match->participantA->name }}</p>
                <p class="text-xs text-gray-400 mt-1">Pemain A</p>
            </div>
            <div class="px-4">
                <span class="text-2xl font-bold text-gray-300">VS</span>
            </div>
            <div class="text-center flex-1">
                <p class="text-xl font-bold text-[#F97316]">{{ $match->participantB->name }}</p>
                <p class="text-xs text-gray-400 mt-1">Pemain B</p>
            </div>
        </div>
        <div class="mt-3 text-center">
            <span class="badge {{ $match->status === 'ongoing' ? 'badge-yellow' : ($match->status === 'finished' ? 'badge-green' : 'badge-gray') }}">
                {{ $match->status === 'scheduled' ? 'Terjadwal' : ($match->status === 'ongoing' ? 'Berlangsung' : 'Selesai') }}
            </span>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <form action="{{ route('admin.tournaments.matches.update', [$tournament, $match]) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-2 gap-4 mb-5">
                <div>
                    <label for="score_a" class="block text-sm font-medium text-[#14B8A6] mb-1">
                        Skor {{ $match->participantA->name }}
                    </label>
                    <input type="number" id="score_a" name="score_a"
                        value="{{ old('score_a', $match->score_a ?? 0) }}" required min="0"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-teal-500 focus:ring-teal-500 text-center text-2xl font-bold @error('score_a') border-red-500 @enderror">
                    @error('score_a')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="score_b" class="block text-sm font-medium text-[#F97316] mb-1">
                        Skor {{ $match->participantB->name }}
                    </label>
                    <input type="number" id="score_b" name="score_b"
                        value="{{ old('score_b', $match->score_b ?? 0) }}" required min="0"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring-orange-500 text-center text-2xl font-bold @error('score_b') border-red-500 @enderror">
                    @error('score_b')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mb-5">
                <label for="referee_id" class="block text-sm font-medium text-gray-700 mb-1">Wasit</label>
                <select id="referee_id" name="referee_id"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:border-teal-500 focus:ring-teal-500">
                    <option value="">— Pilih Wasit —</option>
                    @foreach($referees as $referee)
                    <option value="{{ $referee->id }}" {{ old('referee_id', $match->referee_id) == $referee->id ? 'selected' : '' }}>
                        {{ $referee->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-6">
                <label class="flex items-center space-x-2 cursor-pointer">
                    <input type="checkbox" name="finalize" value="1"
                        class="rounded border-gray-300 text-teal-600 shadow-sm focus:ring-teal-500">
                    <span class="text-sm font-medium text-gray-700">Selesaikan pertandingan (hitung pemenang & poin)</span>
                </label>
            </div>

            <div class="flex items-center justify-end space-x-3">
                <a href="{{ route('admin.tournaments.matches.index', $tournament) }}" class="btn-secondary">Batal</a>
                <button type="submit" class="btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
