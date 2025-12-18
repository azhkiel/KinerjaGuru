<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-3xl font-bold text-gray-900">
                    Input Matriks Perbandingan AHP
                </h2>
                <p class="mt-1 text-sm text-gray-600">
                    Analytical Hierarchy Process - 5 Kriteria
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- SUCCESS ALERT --}}
            @if(session('success'))
                <div class="mb-8 animate-fade-in">
                    <div class="bg-gradient-to-r from-green-50 to-emerald-50 border-l-4 border-green-500 rounded-lg p-4 shadow-md">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-green-800">
                                    {{ session('success') }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- MAIN MATRIX CARD --}}
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden mb-8">
                
                {{-- Card Header --}}
                <div class="bg-gradient-to-r from-indigo-600 via-blue-600 to-purple-600 px-8 py-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-2xl font-bold text-white">
                                Matriks Perbandingan Berpasangan
                            </h3>
                            <p class="text-indigo-100 text-sm mt-1">
                                Masukkan nilai perbandingan antar kriteria (skala 1-9)
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Form Content --}}
                <div class="p-8">
                    {{-- Information Box --}}
                    <div class="mb-6 bg-blue-50 border-l-4 border-blue-400 p-4 rounded-r-lg">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-blue-700">
                                    <strong>Petunjuk:</strong> Diagonal bernilai 1 (tidak dapat diubah). Isi nilai perbandingan pada sel lainnya dengan skala: 1 = Sama penting, 3 = Sedikit lebih penting, 5 = Lebih penting, 7 = Sangat lebih penting, 9 = Mutlak lebih penting
                                </p>
                            </div>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('ahp.calculate') }}">
                        @csrf

                        {{-- Table Container --}}
                        <div class="overflow-x-auto rounded-xl border border-gray-200 shadow-sm">
                            <table class="w-full min-w-max">
                                <thead>
                                    <tr class="bg-gradient-to-r from-gray-50 to-slate-100">
                                        <th class="sticky left-0 z-10 bg-gradient-to-r from-gray-50 to-slate-100 border-r-2 border-gray-300 px-6 py-4 text-left">
                                            <span class="text-sm font-bold text-gray-700 uppercase tracking-wider">Kriteria</span>
                                        </th>
                                        @foreach ($criteria as $c)
                                            <th class="border-r border-gray-200 px-4 py-4 last:border-r-0">
                                                <div class="flex flex-col items-center">
                                                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-indigo-100 text-indigo-700 font-bold text-sm mb-1">
                                                        {{ $c->code }}
                                                    </span>
                                                </div>
                                            </th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 bg-white">
                                    @foreach ($criteria as $i => $row)
                                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                                            <th class="sticky left-0 z-10 bg-white hover:bg-gray-50 border-r-2 border-gray-300 px-6 py-4 text-left transition-colors duration-150">
                                                <div class="flex items-center space-x-3">
                                                    <div class="flex-shrink-0">
                                                        <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-indigo-100 text-indigo-700 font-bold text-sm">
                                                            {{ $row->code }}
                                                        </span>
                                                    </div>
                                                    <div>
                                                        <div class="text-sm font-semibold text-gray-900">{{ $row->name }}</div>
                                                        <div class="text-xs text-gray-500">{{ $row->code }}</div>
                                                    </div>
                                                </div>
                                            </th>

                                            @foreach ($criteria as $j => $col)
                                                <td class="border-r border-gray-200 px-3 py-4 last:border-r-0">
                                                    @if ($i === $j)
                                                        {{-- Diagonal Cell --}}
                                                        <div class="flex justify-center">
                                                            <div class="w-16 h-16 flex items-center justify-center rounded-lg bg-gradient-to-br from-indigo-500 to-purple-600 shadow-lg">
                                                                <span class="text-2xl font-bold text-white">1</span>
                                                            </div>
                                                        </div>
                                                        <input type="hidden" name="matrix[{{ $i }}][{{ $j }}]" value="1">
                                                    @else
                                                        {{-- Input Cell --}}
                                                        <input
                                                            type="number"
                                                            step="any"
                                                            name="matrix[{{ $i }}][{{ $j }}]"
                                                            value=""
                                                            required
                                                            placeholder="1-9"
                                                            class="w-20 h-12 text-center border-2 border-gray-300 rounded-lg px-3 py-2 text-sm font-medium text-gray-900 
                                                                   focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 
                                                                   hover:border-indigo-400 transition-all duration-200
                                                                   placeholder-gray-400"
                                                        >
                                                    @endif
                                                </td>
                                            @endforeach
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{-- Submit Button --}}
                        <div class="mt-8 flex justify-center">
                            <button
                                type="submit"
                                class="group relative inline-flex items-center justify-center px-8 py-4 text-lg font-semibold text-white bg-gradient-to-r from-indigo-600 via-blue-600 to-purple-600 rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                            >
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                </svg>
                                Hitung & Simpan Bobot
                                <svg class="w-5 h-5 ml-2 transform group-hover:translate-x-1 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                </svg>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- RESULTS SECTION --}}
            @if($criteria->first()?->weight)
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                    
                    {{-- Results Header --}}
                    <div class="bg-gradient-to-r from-emerald-600 via-teal-600 to-cyan-600 px-8 py-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-2xl font-bold text-white">
                                    Hasil Perhitungan Bobot Kriteria
                                </h3>
                                <p class="text-emerald-100 text-sm mt-1">
                                    Data tersimpan di database
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Results Content --}}
                    <div class="p-8">
                        <div class="overflow-hidden rounded-xl border border-gray-200 shadow-sm">
                            <table class="w-full">
                                <thead>
                                    <tr class="bg-gradient-to-r from-gray-50 to-slate-100">
                                        <th class="border-b-2 border-gray-300 px-6 py-4 text-left">
                                            <span class="text-sm font-bold text-gray-700 uppercase tracking-wider">Kriteria</span>
                                        </th>
                                        <th class="border-b-2 border-gray-300 px-6 py-4 text-center">
                                            <span class="text-sm font-bold text-gray-700 uppercase tracking-wider">Bobot</span>
                                        </th>
                                        <th class="border-b-2 border-gray-300 px-6 py-4 text-center">
                                            <span class="text-sm font-bold text-gray-700 uppercase tracking-wider">Persentase</span>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 bg-white">
                                    @foreach ($criteria as $c)
                                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                                            <td class="px-6 py-5">
                                                <div class="flex items-center space-x-4">
                                                    <div class="flex-shrink-0">
                                                        <span class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 text-white font-bold shadow-md">
                                                            {{ $c->code }}
                                                        </span>
                                                    </div>
                                                    <div>
                                                        <div class="text-base font-semibold text-gray-900">{{ $c->name }}</div>
                                                        <div class="text-sm text-gray-500">Kode: {{ $c->code }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-5 text-center">
                                                <span class="inline-flex items-center px-4 py-2 rounded-full text-base font-bold bg-gradient-to-r from-emerald-100 to-teal-100 text-emerald-800 shadow-sm">
                                                    {{ number_format($c->weight->weight ?? 0, 4) }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-5">
                                                <div class="flex items-center justify-center space-x-3">
                                                    <div class="flex-1 max-w-xs">
                                                        <div class="relative w-full bg-gray-200 rounded-full h-3 overflow-hidden shadow-inner">
                                                            <div 
                                                                class="absolute top-0 left-0 h-full bg-gradient-to-r from-emerald-500 via-teal-500 to-cyan-500 rounded-full transition-all duration-1000 ease-out shadow-sm" 
                                                                style="width: {{ ($c->weight->weight ?? 0) * 100 }}%"
                                                            ></div>
                                                        </div>
                                                    </div>
                                                    <span class="text-base font-bold text-gray-900 min-w-[4rem] text-right">
                                                        {{ number_format(($c->weight->weight ?? 0) * 100, 2) }}%
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>

    <style>
        @keyframes fade-in {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .animate-fade-in {
            animation: fade-in 0.5s ease-out;
        }
    </style>

</x-app-layout>