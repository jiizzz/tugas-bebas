<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dasbor') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <!-- Welcome / Guide Card -->
            <div class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white rounded-2xl shadow-xl overflow-hidden relative">
                 <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 rounded-full bg-white opacity-10"></div>
                 <div class="absolute bottom-0 left-0 -mb-4 -ml-4 w-24 h-24 rounded-full bg-white opacity-10"></div>
                <div class="p-8 flex items-start space-x-6 relative z-10">
                    <div class="flex-shrink-0 bg-white/20 p-3 rounded-full backdrop-blur-sm">
                        <svg class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold tracking-tight text-white">
                            {{ __('Selamat Datang di Garasi Digital Anda!') }}
                        </h3>
                        <p class="mt-2 text-blue-100 text-lg leading-relaxed">
                            {{ __('Kelola kondisi kendaraan dengan mudah. Catat servis, pantau biaya, dan jadwalkan perawatan berikutnya agar performa tetap prima.') }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 border-l-4 border-indigo-600 flex items-center">
                <div class="p-4 bg-indigo-100 dark:bg-indigo-900 rounded-full mr-4">
                    <svg class="w-8 h-8 text-indigo-700 dark:text-indigo-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
                </div>
                <div>
                    <p class="text-sm font-bold text-gray-600 dark:text-gray-400 uppercase tracking-wide">{{ __('Total Kendaraan') }}</p>
                    <p class="text-3xl font-extrabold text-gray-900 dark:text-white">{{ $totalVehicles }}</p>
                </div>
            </div>
            
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 border-l-4 border-emerald-500 flex items-center">
                <div class="p-4 bg-emerald-100 dark:bg-emerald-900 rounded-full mr-4">
                    <svg class="w-8 h-8 text-emerald-700 dark:text-emerald-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <div>
                    <p class="text-sm font-bold text-gray-600 dark:text-gray-400 uppercase tracking-wide">{{ __('Biaya Bulan Ini') }}</p>
                    <p class="text-3xl font-extrabold text-gray-900 dark:text-white">Rp {{ number_format($costThisMonth, 0, ',', '.') }}</p>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 border-l-4 border-orange-500 flex items-center">
                <div class="p-4 bg-orange-100 dark:bg-orange-900 rounded-full mr-4">
                    <svg class="w-8 h-8 text-orange-700 dark:text-orange-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <div>
                    <p class="text-sm font-bold text-gray-600 dark:text-gray-400 uppercase tracking-wide">{{ __('Servis Bulan Depan') }}</p>
                    <p class="text-3xl font-extrabold text-gray-900 dark:text-white">{{ $upcomingServices->count() }}</p>
                </div>
            </div>
        </div>

            <!-- Quick Action for Motorcyclists -->
            <div class="bg-gradient-to-r from-gray-900 to-gray-800 dark:from-gray-800 dark:to-gray-900 rounded-2xl shadow-lg overflow-hidden">
                <div class="p-8 flex flex-col md:flex-row justify-between items-center md:items-start">
                    <div class="md:flex-1">
                        <h3 class="text-xl font-bold text-white flex items-center">
                            <svg class="h-6 w-6 mr-2 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                            {{ __('Mulai Mencatat!') }}
                        </h3>
                        <p class="text-gray-400 mt-2">{{ __('Punya motor atau mobil baru? Segera daftarkan agar riwayat perawatannya tercatat rapi sejak awal.') }}</p>
                    </div>
                     <div class="mt-6 md:mt-0 flex space-x-4">
                        <a href="{{ route('vehicles.create', ['type' => 'Motor']) }}" class="flex items-center bg-indigo-600 text-white px-6 py-3 rounded-full font-bold hover:bg-indigo-500 transition shadow-lg hover:shadow-indigo-500/50">
                            <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
                            {{ __('Tambah Motor') }}
                        </a>
                        <a href="{{ route('vehicles.create', ['type' => 'Mobil']) }}" class="flex items-center bg-gray-700 text-white px-6 py-3 rounded-full font-bold hover:bg-gray-600 transition shadow-lg">
                            <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
                            {{ __('Tambah Mobil') }}
                        </a>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Upcoming Service List -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden">
                    <div class="p-6 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100 flex items-center">
                             <svg class="h-5 w-5 mr-2 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            {{ __('Jadwal Servis Terdekat') }}
                        </h3>
                    </div>
                    <div class="p-6">
                        @if($upcomingServices->isEmpty())
                            <div class="text-center py-8">
                                <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-green-100 text-green-500 mb-3">
                                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                </div>
                                <p class="text-gray-500 text-sm">{{ __('Semua aman! Tidak ada jadwal servis dalam 30 hari kedepan.') }}</p>
                            </div>
                        @else
                            <ul class="space-y-4">
                                @foreach($upcomingServices as $service)
                                    <li class="flex justify-between items-center p-4 bg-gray-50 dark:bg-gray-700/50 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                                        <div class="flex items-center">
                                            <div class="w-2 h-2 rounded-full bg-amber-500 mr-3"></div>
                                            <span class="text-gray-800 dark:text-gray-200 font-semibold">{{ $service['vehicle'] }}</span>
                                        </div>
                                        <div class="text-sm bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-300 py-1 px-3 rounded-full font-bold">
                                            {{ $service['date']->format('d M Y') }}
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>

                <!-- Recent Activity -->
                 <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden">
                    <div class="p-6 border-b border-gray-100 dark:border-gray-700">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100 flex items-center">
                            <svg class="h-5 w-5 mr-2 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                            {{ __('Aktivitas Terakhir') }}
                        </h3>
                    </div>
                    <div class="p-6">
                        @if($recentServices->isEmpty())
                              <div class="text-center py-8">
                                <p class="text-gray-500 text-sm">{{ __('Belum ada riwayat servis. Yuk catat servis pertama Anda!') }}</p>
                            </div>
                        @else
                             <ul class="space-y-4">
                                @foreach($recentServices as $record)
                                    <li class="flex justify-between items-center p-4 bg-gray-50 dark:bg-gray-700/50 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                                        <div class="flex-1 min-w-0 pr-4">
                                            <div class="text-gray-900 dark:text-gray-100 font-bold truncate">{{ $record->vehicle->brand }}</div>
                                            <div class="text-sm text-gray-500 dark:text-gray-400 truncate">{{ $record->description }}</div>
                                        </div>
                                        <div class="text-right flex-shrink-0">
                                            <div class="text-sm font-bold text-gray-900 dark:text-gray-100">Rp {{ number_format($record->cost, 0, ',', '.') }}</div>
                                            <div class="text-xs text-gray-400">{{ $record->service_date->format('d M') }}</div>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
