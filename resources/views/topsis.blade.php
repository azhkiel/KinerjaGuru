<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Metode TOPSIS
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 space-y-8">
                    
                    <!-- 1. Matriks Keputusan -->
                    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-lg p-6">
                        <h2 class="text-2xl font-bold text-gray-800 mb-4 flex items-center">
                            <span class="bg-blue-600 text-white rounded-full w-8 h-8 flex items-center justify-center mr-3 text-sm">1</span>
                            Matriks Keputusan
                        </h2>
                        <div class="overflow-x-auto">
                            <table class="min-w-full bg-white rounded-lg overflow-hidden shadow-md">
                                <thead class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-sm font-semibold">Guru</th>
                                        @foreach($criteria as $c)
                                            <th class="px-6 py-3 text-center text-sm font-semibold">{{ $c->code }}</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @foreach($matrix as $id => $row)
                                    <tr class="hover:bg-blue-50 transition-colors">
                                        <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $teachers->where('id',$id)->first()->name }}</td>
                                        @foreach($row as $v)
                                            <td class="px-6 py-4 text-sm text-center text-gray-700">{{ $v }}</td>
                                        @endforeach
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- 2. Matriks Ternormalisasi -->
                    <div class="bg-gradient-to-r from-green-50 to-emerald-50 rounded-lg p-6">
                        <h2 class="text-2xl font-bold text-gray-800 mb-4 flex items-center">
                            <span class="bg-green-600 text-white rounded-full w-8 h-8 flex items-center justify-center mr-3 text-sm">2</span>
                            Matriks Ternormalisasi
                        </h2>
                        <div class="overflow-x-auto">
                            <table class="min-w-full bg-white rounded-lg overflow-hidden shadow-md">
                                <thead class="bg-gradient-to-r from-green-600 to-emerald-600 text-white">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-sm font-semibold">Guru</th>
                                        @foreach($criteria as $c)
                                            <th class="px-6 py-3 text-center text-sm font-semibold">{{ $c->code }}</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @foreach($normalized as $id => $row)
                                    <tr class="hover:bg-green-50 transition-colors">
                                        <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $teachers->where('id',$id)->first()->name }}</td>
                                        @foreach($row as $v)
                                            <td class="px-6 py-4 text-sm text-center text-gray-700 font-mono">{{ number_format($v,4) }}</td>
                                        @endforeach
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- 3. Matriks Ternormalisasi Terbobot -->
                    <div class="bg-gradient-to-r from-purple-50 to-pink-50 rounded-lg p-6">
                        <h2 class="text-2xl font-bold text-gray-800 mb-4 flex items-center">
                            <span class="bg-purple-600 text-white rounded-full w-8 h-8 flex items-center justify-center mr-3 text-sm">3</span>
                            Matriks Ternormalisasi Terbobot
                        </h2>
                        <div class="overflow-x-auto">
                            <table class="min-w-full bg-white rounded-lg overflow-hidden shadow-md">
                                <thead class="bg-gradient-to-r from-purple-600 to-pink-600 text-white">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-sm font-semibold">Guru</th>
                                        @foreach($criteria as $c)
                                            <th class="px-6 py-3 text-center text-sm font-semibold">{{ $c->code }}</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @foreach($weighted as $id => $row)
                                    <tr class="hover:bg-purple-50 transition-colors">
                                        <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $teachers->where('id',$id)->first()->name }}</td>
                                        @foreach($row as $v)
                                            <td class="px-6 py-4 text-sm text-center text-gray-700 font-mono">{{ number_format($v,4) }}</td>
                                        @endforeach
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- 4. Solusi Ideal -->
                    <div class="bg-gradient-to-r from-amber-50 to-orange-50 rounded-lg p-6">
                        <h2 class="text-2xl font-bold text-gray-800 mb-4 flex items-center">
                            <span class="bg-amber-600 text-white rounded-full w-8 h-8 flex items-center justify-center mr-3 text-sm">4</span>
                            Solusi Ideal
                        </h2>
                        <div class="overflow-x-auto">
                            <table class="min-w-full bg-white rounded-lg overflow-hidden shadow-md">
                                <thead class="bg-gradient-to-r from-amber-600 to-orange-600 text-white">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-sm font-semibold">Solusi</th>
                                        @foreach($criteria as $c)
                                            <th class="px-6 py-3 text-center text-sm font-semibold">{{ $c->code }}</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    <tr class="hover:bg-amber-50 transition-colors">
                                        <td class="px-6 py-4 text-sm font-semibold text-green-700">Ideal Positif (+)</td>
                                        @foreach($idealPlus as $v)
                                            <td class="px-6 py-4 text-sm text-center text-gray-700 font-mono">{{ number_format($v,4) }}</td>
                                        @endforeach
                                    </tr>
                                    <tr class="hover:bg-amber-50 transition-colors">
                                        <td class="px-6 py-4 text-sm font-semibold text-red-700">Ideal Negatif (−)</td>
                                        @foreach($idealMin as $v)
                                            <td class="px-6 py-4 text-sm text-center text-gray-700 font-mono">{{ number_format($v,4) }}</td>
                                        @endforeach
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- 5. Nilai Preferensi (Tanpa Ranking) -->
                    <div class="bg-gradient-to-r from-cyan-50 to-teal-50 rounded-lg p-6">
                        <h2 class="text-2xl font-bold text-gray-800 mb-4 flex items-center">
                            <span class="bg-cyan-600 text-white rounded-full w-8 h-8 flex items-center justify-center mr-3 text-sm">5</span>
                            Nilai Preferensi (Tanpa Ranking)
                        </h2>
                        <div class="overflow-x-auto">
                            <table class="min-w-full bg-white rounded-lg overflow-hidden shadow-md">
                                <thead class="bg-gradient-to-r from-cyan-600 to-teal-600 text-white">
                                    <tr>
                                        <th class="px-6 py-3 text-center text-sm font-semibold">No</th>
                                        <th class="px-6 py-3 text-left text-sm font-semibold">Guru</th>
                                        <th class="px-6 py-3 text-center text-sm font-semibold">Nilai Preferensi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @foreach($rawResults as $i => $r)
                                    <tr class="hover:bg-cyan-50 transition-colors">
                                        <td class="px-6 py-4 text-sm text-center text-gray-600">{{ $i + 1 }}</td>
                                        <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $r['teacher'] }}</td>
                                        <td class="px-6 py-4 text-sm text-center text-gray-700 font-mono">{{ number_format($r['score'],4) }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- 6. Ranking Akhir -->
                    <div class="bg-gradient-to-r from-rose-50 to-red-50 rounded-lg p-6">
                        <h2 class="text-2xl font-bold text-gray-800 mb-4 flex items-center">
                            <span class="bg-rose-600 text-white rounded-full w-8 h-8 flex items-center justify-center mr-3 text-sm">6</span>
                            Ranking Akhir
                        </h2>
                        <div class="overflow-x-auto">
                            <table class="min-w-full bg-white rounded-lg overflow-hidden shadow-md">
                                <thead class="bg-gradient-to-r from-rose-600 to-red-600 text-white">
                                    <tr>
                                        <th class="px-6 py-3 text-center text-sm font-semibold">Ranking</th>
                                        <th class="px-6 py-3 text-left text-sm font-semibold">Guru</th>
                                        <th class="px-6 py-3 text-center text-sm font-semibold">Nilai Preferensi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @foreach($rankedResults as $i => $r)
                                    <tr class="hover:bg-rose-50 transition-colors {{ $i === 0 ? 'bg-yellow-50' : '' }}">
                                        <td class="px-6 py-4 text-center">
                                            @if($i === 0)
                                                <span class="inline-flex items-center justify-center w-8 h-8 bg-yellow-400 text-yellow-900 rounded-full font-bold">🏆</span>
                                            @elseif($i === 1)
                                                <span class="inline-flex items-center justify-center w-8 h-8 bg-gray-300 text-gray-800 rounded-full font-bold">2</span>
                                            @elseif($i === 2)
                                                <span class="inline-flex items-center justify-center w-8 h-8 bg-orange-300 text-orange-900 rounded-full font-bold">3</span>
                                            @else
                                                <span class="inline-flex items-center justify-center w-8 h-8 bg-gray-200 text-gray-700 rounded-full font-semibold">{{ $i + 1 }}</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-sm font-medium {{ $i === 0 ? 'text-yellow-900 font-bold' : 'text-gray-900' }}">
                                            {{ $r['teacher'] }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-center font-mono {{ $i === 0 ? 'text-yellow-900 font-bold' : 'text-gray-700' }}">
                                            {{ number_format($r['score'],4) }}
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>