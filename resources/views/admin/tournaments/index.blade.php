@extends('layouts.app')
@section('title', 'Daftar Turnamen')

@section('content')
<div class="space-y-4">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Daftar Turnamen</h2>
            <p class="text-sm text-gray-500">Kelola semua turnamen badminton</p>
        </div>
        <a href="{{ route('admin.tournaments.create') }}" class="btn-primary">
            + Buat Turnamen
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        @if($tournaments->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Turnamen</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tahun</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Target Poin</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Peserta</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pertandingan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($tournaments as $tournament)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="font-medium text-gray-900">{{ $tournament->name }}</div>
                        </td>
                        <td class="px-6 py-4 text-gray-600">{{ $tournament->year }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $tournament->point_target }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $tournament->participants_count }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $tournament->matches_count }}</td>
                        <td class="px-6 py-4">
                            <span class="badge {{ $tournament->status === 'ongoing' ? 'badge-blue' : ($tournament->status === 'finished' ? 'badge-green' : 'badge-gray') }}">
                                {{ $tournament->status === 'draft' ? 'Draft' : ($tournament->status === 'ongoing' ? 'Berlangsung' : 'Selesai') }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end space-x-2">
                                <a href="{{ route('admin.tournaments.show', $tournament) }}"
                                   class="text-teal-600 hover:text-teal-700 text-sm font-medium">Detail</a>
                                <a href="{{ route('admin.tournaments.edit', $tournament) }}"
                                   class="text-blue-600 hover:text-blue-700 text-sm font-medium">Edit</a>
                                <form action="{{ route('admin.tournaments.destroy', $tournament) }}" method="POST"
                                      onsubmit="return confirm('Hapus turnamen ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-700 text-sm font-medium">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t">
            {{ $tournaments->links() }}
        </div>
        @else
        <div class="text-center py-12">
            <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
            </svg>
            <p class="mt-2 text-gray-500">Belum ada turnamen.</p>
            <a href="{{ route('admin.tournaments.create') }}" class="mt-4 btn-primary inline-flex">Buat Turnamen Pertama</a>
        </div>
        @endif
    </div>
</div>
@endsection
