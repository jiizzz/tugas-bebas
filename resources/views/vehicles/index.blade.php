<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Daftar Kendaraan') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Header Section -->
            <div class="flex flex-col md:flex-row justify-between items-center mb-8">
                <div class="mb-4 md:mb-0">
                    <h2 class="text-3xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-indigo-600 to-blue-500">
                        {{ __('Garasi Saya') }}
                    </h2>
                    <p class="text-gray-500 dark:text-gray-400 mt-1">{{ __('Kelola kendaraan dan pantau riwayat servisnya di sini.') }}</p>
                </div>
                <a href="{{ route('vehicles.create') }}" class="inline-flex items-center px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-full font-bold shadow-lg transform transition hover:-translate-y-1 hover:shadow-xl">
                    <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
                    {{ __('Tambah Kendaraan') }}
                </a>
            </div>

            @if($vehicles->isEmpty())
                <!-- Empty State -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl p-12 text-center shadow-lg border border-gray-100 dark:border-gray-700">
                    <div class="inline-flex items-center justify-center w-24 h-24 bg-indigo-50 dark:bg-gray-700 rounded-full mb-6">
                        <svg class="w-12 h-12 text-indigo-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-2">{{ __('Belum Ada Kendaraan') }}</h3>
                    <p class="text-gray-500 dark:text-gray-400 max-w-sm mx-auto mb-6">{{ __('Mulai dengan menambahkan motor atau mobil Anda untuk mencatat riwayat servis.') }}</p>
                    <a href="{{ route('vehicles.create') }}" class="text-indigo-600 font-semibold hover:text-indigo-800">{{ __('+ Tambah Sekarang') }}</a>
                </div>
            @else
                <!-- Vehicle Grid (Gallery View) -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($vehicles as $vehicle)
                        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-md hover:shadow-xl transition duration-300 border border-gray-100 dark:border-gray-700 overflow-hidden group">
                            <!-- Card Header (Color bar) -->
                            <div class="h-2 w-full bg-indigo-600"></div>
                            
                            <div class="p-6">
                                <div class="flex justify-between items-start mb-4">
                                    <div class="bg-indigo-100 dark:bg-indigo-900 p-3 rounded-2xl">
                                         @if(strtolower($vehicle->type) == 'mobil')
                                             <svg class="w-8 h-8 text-indigo-700 dark:text-indigo-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0" />
                                            </svg>
                                        @else
                                            <!-- Motor Icon -->
                                            <svg class="w-8 h-8 text-indigo-700 dark:text-indigo-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                            </svg>
                                        @endif
                                    </div>
                                    <div class="text-right">
                                        <span class="inline-block px-3 py-1 text-sm font-extrabold rounded-full bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200">
                                            {{ $vehicle->year }}
                                        </span>
                                    </div>
                                </div>

                                <h3 class="text-2xl font-extrabold text-gray-900 dark:text-white mb-1 group-hover:text-indigo-700 transition">{{ $vehicle->brand }} {{ $vehicle->type }}</h3>
                                <p class="text-gray-700 dark:text-gray-300 font-mono text-base font-bold mb-6">{{ $vehicle->license_plate }}</p>

                                <div class="grid grid-cols-2 gap-3">
                                    <a href="{{ route('service-records.create', $vehicle) }}" class="flex items-center justify-center px-4 py-2 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 rounded-lg font-bold text-sm transition">
                                        <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
                                        Servis
                                    </a>
                                    <a href="{{ route('vehicles.show', $vehicle) }}" class="flex items-center justify-center px-4 py-2 bg-gray-50 hover:bg-gray-100 text-gray-700 rounded-lg font-bold text-sm transition">
                                        Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
