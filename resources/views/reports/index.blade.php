<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Laporan Servis') }}
            </h2>
            <a href="{{ route('vehicles.index') }}" class="text-sm bg-indigo-600 text-white px-3 py-1 rounded-md hover:bg-indigo-500">
                {{ __('+ Catat Servis Baru') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Guide Block -->
            <div class="bg-indigo-50 dark:bg-indigo-900 border-l-4 border-indigo-400 p-4 rounded-r-lg shadow-sm">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-indigo-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M3 3a1 1 0 000 2v8a2 2 0 002 2h2.586l-1.293 1.293a1 1 0 101.414 1.414L10 15.414l2.293 2.293a1 1 0 001.414-1.414L12.414 15H15a2 2 0 002-2V5a1 1 0 00-1-1H3zm11 4a1 1 0 10-2 0 1 1 0 002 0zm-1 2.414L9.293 5.707a1 1 0 00-1.414 0L4.293 9.293a1 1 0 001.414 1.414L9 7.414V13a1 1 0 102 0V9.414z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm leading-5 font-medium text-indigo-800 dark:text-indigo-100">
                            {{ __('Laporan Keuangan & Riwayat Servis') }}
                        </h3>
                        <div class="mt-2 text-sm leading-5 text-indigo-700 dark:text-indigo-200">
                             <p>{{ __('Gunakan filter di bawah untuk mencari riwayat servis tertentu. Anda dapat mencetak laporan ini untuk arsip pribadi.') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter Section -->
            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <form method="GET" action="{{ route('reports.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-lg border border-gray-100 dark:border-gray-700">
                <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100 mb-4 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" /></svg>
                    {{ __('Filter Laporan') }}
                </h3>
                <form method="GET" action="{{ route('reports.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <!-- Vehicle Filter -->
                    <div>
                        <x-input-label for="vehicle_id" :value="__('Kendaraan')" />
                        <select id="vehicle_id" name="vehicle_id" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-lg shadow-sm">
                            <option value="">{{ __('Semua Kendaraan') }}</option>
                            @foreach($vehicles as $vehicle)
                                <option value="{{ $vehicle->id }}" {{ request('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                                    {{ $vehicle->brand }} {{ $vehicle->type }} ({{ $vehicle->license_plate }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Start Date -->
                    <div>
                        <x-input-label for="start_date" :value="__('Dari Tanggal')" />
                        <x-text-input id="start_date" class="block mt-1 w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm" type="date" name="start_date" :value="request('start_date')" />
                    </div>

                    <!-- End Date -->
                    <div>
                        <x-input-label for="end_date" :value="__('Sampai Tanggal')" />
                        <x-text-input id="end_date" class="block mt-1 w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm" type="date" name="end_date" :value="request('end_date')" />
                    </div>

                    <!-- Filter Button -->
                    <div class="flex items-end">
                        <x-primary-button class="w-full justify-center h-[42px] bg-indigo-600 hover:bg-indigo-700 rounded-lg">
                            {{ __('Terapkan Filter') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>

            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-gradient-to-br from-indigo-500 to-blue-600 rounded-2xl shadow-lg p-6 text-white flex items-center justify-between">
                    <div>
                        <p class="text-indigo-100 text-sm font-medium uppercase tracking-wider">{{ __('Total Pengeluaran') }}</p>
                        <p class="text-3xl font-bold mt-1">Rp {{ number_format($totalCost, 0, ',', '.') }}</p>
                    </div>
                    <div class="p-3 bg-white/20 rounded-full">
                         <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 border border-gray-100 dark:border-gray-700 flex items-center justify-between">
                    <div>
                         <p class="text-gray-500 dark:text-gray-400 text-sm font-medium uppercase tracking-wider">{{ __('Jumlah Servis') }}</p>
                        <p class="text-3xl font-bold text-gray-900 dark:text-gray-100 mt-1">{{ $serviceRecords->total() }} <span class="text-sm font-normal text-gray-500">kali</span></p>
                    </div>
                     <div class="p-3 bg-indigo-50 dark:bg-gray-700 rounded-full">
                        <svg class="w-8 h-8 text-indigo-600 dark:text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                    </div>
                </div>
            </div>

            <!-- Results Table -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-2xl border border-gray-100 dark:border-gray-700">
                <div class="px-6 py-5 border-b border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/50">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100">{{ __('Rincian Servis') }}</h3>
                </div>
                
                @if($serviceRecords->isEmpty())
                    <div class="text-center py-12">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                           <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 011.414 1.414l5 5a1 1 0 011.414 1.414V19a2 2 0 01-2 2z" />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-gray-100">{{ __('Tidak ada data') }}</h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ __('Tidak ada riwayat servis yang cocok dengan filter ini.') }}</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                             <thead class="bg-gray-50 dark:bg-gray-700 text-gray-500 dark:text-gray-300">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">{{ __('Tanggal') }}</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">{{ __('Kendaraan') }}</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">{{ __('Tipe') }}</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">{{ __('Keterangan') }}</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">{{ __('Biaya') }}</th>
                                </tr>
                            </thead>
                             <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach($serviceRecords as $record)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-100">
                                            {{ $record->service_date->format('d M Y') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-400">
                                            <div class="font-bold text-gray-900 dark:text-gray-100">{{ $record->vehicle->brand }} {{ $record->vehicle->type }}</div>
                                            <div class="text-xs text-gray-500">{{ $record->vehicle->license_plate }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $record->service_type == 'emergency' ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                                                {{ $record->service_type == 'emergency' ? 'Darurat' : 'Rutin' }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400 max-w-xs truncate">
                                            {{ $record->description }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900 dark:text-gray-100">
                                            Rp {{ number_format($record->cost, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="px-6 py-4 bg-gray-50 dark:bg-gray-800 border-t border-gray-100 dark:border-gray-700">
                        {{ $serviceRecords->appends(request()->query())->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <style>
        @media print {
            nav, header, button, .no-print {
                display: none !important;
            }
            body, .min-h-screen {
                background-color: white !important;
            }
            .shadow-sm, .shadow {
                box-shadow: none !important;
            }
        }
    </style>
</x-app-layout>
