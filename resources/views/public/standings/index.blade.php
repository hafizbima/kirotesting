<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Klasemen {{ $tournament->name }} - DBC Cup</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F8FAFC] font-sans antialiased">
    <div class="min-h-screen">
        {{-- Header --}}
        <div class="bg-gradient-to-r from-teal-600 to-teal-500 text-white py-8 px-4">
            <div class="max-w-4xl mx-auto text-center">
                <div class="flex items-center justify-center space-x-2 mb-2">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064" />
                    </svg>
                    <span class="text-2xl font-bold">DBC Cup</span>
                </div>
                <h1 class="text-3xl font-bold">{{ $tournament->name }}</h1>
                <p class="text-teal-100 mt-1">Klasemen {{ $tournament->year }}</p>
                <div class="mt-3">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                        {{ $tournament->status === 'finished' ? 'bg-green-200 text-green-800' : 'bg-teal-200 text-teal-800' }}">
                        {{ $tournament->status === 'finished' ? 'Turnamen Selesai' : 'Live Update' }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Standings Table --}}
        <div class="max-w-4xl mx-auto px-4 py-8">
            @if(count($standings) > 0)
            <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200">
                                <th class="px-4 py-4 text-center text-xs font-semibold text-gray-500 uppercase w-12">#</th>
                                <th class="px-4 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Pemain</th>
                                <th class="px-4 py-4 text-center text-xs font-semibold text-gray-500 uppercase">Main</th>
                                <th class="px-4 py-4 text-center text-xs font-semibold text-gray-500 uppercase">W</th>
                                <th class="px-4 py-4 text-center text-xs font-semibold text-gray-500 uppercase">L</th>
                                <th class="px-4 py-4 text-center text-xs font-semibold text-teal-600 uppercase">Poin</th>
                                <th class="px-4 py-4 text-center text-xs font-semibold text-gray-500 uppercase">Diff</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($standings as $rank => $row)
                            <tr class="border-b border-gray-100
                                {{ $rank === 0 ? 'bg-gradient-to-r from-yellow-50 to-transparent' : '' }}
                                hover:bg-gray-50 transition-colors">
                                <td class="px-4 py-4 text-center">
                                    @if($rank === 0)
                                        <div class="w-8 h-8 rounded-full bg-yellow-400 flex items-center justify-center mx-auto">
                                            <span class="text-yellow-900 font-bold text-sm">1</span>
                                        </div>
                                    @elseif($rank === 1)
                                        <div class="w-8 h-8 rounded-full bg-gray-300 flex items-center justify-center mx-auto">
                                            <span class="text-gray-700 font-bold text-sm">2</span>
                                        </div>
                                    @elseif($rank === 2)
                                        <div class="w-8 h-8 rounded-full bg-orange-300 flex items-center justify-center mx-auto">
                                            <span class="text-orange-800 font-bold text-sm">3</span>
                                        </div>
                                    @else
                                        <span class="text-gray-400 font-medium">{{ $rank + 1 }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-9 h-9 rounded-full flex items-center justify-center text-white font-bold text-sm
                                            {{ $rank === 0 ? 'bg-yellow-400 text-yellow-900' : 'bg-teal-500' }}">
                                            {{ strtoupper(substr($row['participant']->name, 0, 1)) }}
                                        </div>
                                        <span class="font-semibold text-gray-800">{{ $row['participant']->name }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-4 text-center text-gray-600">{{ $row['played'] }}</td>
                                <td class="px-4 py-4 text-center font-semibold text-green-600">{{ $row['wins'] }}</td>
                                <td class="px-4 py-4 text-center text-red-500">{{ $row['losses'] }}</td>
                                <td class="px-4 py-4 text-center">
                                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-teal-500 text-white font-bold text-lg">
                                        {{ $row['total_points'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-center font-semibold
                                    {{ $row['point_diff'] > 0 ? 'text-green-600' : ($row['point_diff'] < 0 ? 'text-red-500' : 'text-gray-400') }}">
                                    {{ $row['point_diff'] > 0 ? '+' : '' }}{{ $row['point_diff'] }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <p class="text-center text-xs text-gray-400 mt-4">
                Diperbarui otomatis · Urutan berdasarkan Total Poin → Selisih Poin
            </p>
            @else
            <div class="text-center py-16">
                <svg class="mx-auto h-16 w-16 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
                <p class="mt-4 text-gray-400 text-lg">Pertandingan belum dimulai</p>
            </div>
            @endif
        </div>
    </div>
</body>
</html>
