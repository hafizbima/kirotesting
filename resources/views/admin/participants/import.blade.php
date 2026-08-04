@extends('layouts.app')
@section('title', 'Import Peserta')

@section('content')
<div class="max-w-xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('admin.tournaments.show', $tournament) }}" class="text-sm text-teal-600 hover:text-teal-700">← Kembali ke {{ $tournament->name }}</a>
        <h2 class="text-2xl font-bold text-gray-800 mt-2">Import Peserta dari Excel</h2>
        <p class="text-gray-500">Turnamen: {{ $tournament->name }}</p>
    </div>

    {{-- Info --}}
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
        <h4 class="text-sm font-semibold text-blue-700 mb-2">Format File Excel</h4>
        <p class="text-sm text-blue-600">Buat file Excel dengan kolom header <strong>name</strong> atau <strong>nama</strong>, lalu isi nama peserta di bawahnya.</p>
        <div class="mt-2 bg-white rounded p-2 text-xs font-mono">
            <div class="font-bold text-gray-700">name</div>
            <div class="text-gray-600">Ahmad Budi</div>
            <div class="text-gray-600">Candra Dewi</div>
            <div class="text-gray-600">Eka Fajar</div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <form action="{{ route('admin.tournaments.participants.import', $tournament) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-5">
                <label for="file" class="block text-sm font-medium text-gray-700 mb-1">File Excel (.xlsx, .xls, .csv) <span class="text-red-500">*</span></label>
                <input type="file" id="file" name="file" accept=".xlsx,.xls,.csv" required
                    class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100">
                @error('file')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-gray-400">Maksimal 2MB</p>
            </div>

            <div class="flex items-center justify-end space-x-3">
                <a href="{{ route('admin.tournaments.show', $tournament) }}" class="btn-secondary">Batal</a>
                <button type="submit" class="btn-primary">📥 Import Peserta</button>
            </div>
        </form>
    </div>
</div>
@endsection
