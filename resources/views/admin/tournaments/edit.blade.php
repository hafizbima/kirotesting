@extends('layouts.app')
@section('title', 'Edit Turnamen')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('admin.tournaments.show', $tournament) }}" class="text-sm text-teal-600 hover:text-teal-700">← Kembali ke Detail</a>
        <h2 class="text-2xl font-bold text-gray-800 mt-2">Edit Turnamen</h2>
        <p class="text-gray-500">{{ $tournament->name }}</p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <form action="{{ route('admin.tournaments.update', $tournament) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-5">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Turnamen <span class="text-red-500">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name', $tournament->name) }}" required
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:border-teal-500 focus:ring-teal-500 @error('name') border-red-500 @enderror">
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-2 gap-4 mb-5">
                <div>
                    <label for="year" class="block text-sm font-medium text-gray-700 mb-1">Tahun <span class="text-red-500">*</span></label>
                    <input type="number" id="year" name="year" value="{{ old('year', $tournament->year) }}" required
                        min="2000" max="2100"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-teal-500 focus:ring-teal-500 @error('year') border-red-500 @enderror">
                    @error('year')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="point_target" class="block text-sm font-medium text-gray-700 mb-1">Target Poin <span class="text-red-500">*</span></label>
                    <input type="number" id="point_target" name="point_target" value="{{ old('point_target', $tournament->point_target) }}" required
                        min="10"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-teal-500 focus:ring-teal-500 @error('point_target') border-red-500 @enderror">
                    @error('point_target')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mb-6">
                <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status <span class="text-red-500">*</span></label>
                <select id="status" name="status" required
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:border-teal-500 focus:ring-teal-500">
                    <option value="draft" {{ old('status', $tournament->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="ongoing" {{ old('status', $tournament->status) === 'ongoing' ? 'selected' : '' }}>Berlangsung</option>
                    <option value="finished" {{ old('status', $tournament->status) === 'finished' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>

            <div class="flex items-center justify-end space-x-3">
                <a href="{{ route('admin.tournaments.show', $tournament) }}" class="btn-secondary">Batal</a>
                <button type="submit" class="btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection
