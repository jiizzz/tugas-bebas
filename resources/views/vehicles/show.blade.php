<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Detail Kendaraan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Vehicle Info -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
    <div class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Left Column: Vehicle Info -->
                <div class="lg:col-span-1 space-y-6">
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-2xl border border-gray-100 dark:border-gray-700">
                        <div class="p-6">
                            <div class="flex flex-col items-center pb-6 border-b border-gray-100 dark:border-gray-700">
                                <div class="w-24 h-24 bg-gradient-to-br from-indigo-500 to-blue-600 rounded-full flex items-center justify-center shadow-lg mb-4">
                                    <span class="text-3xl font-bold text-white">{{ substr($vehicle->brand, 0, 1) }}</span>
                                </div>
                                <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $vehicle->brand }} {{ $vehicle->type }}</h2>
                                <p class="text-xl text-indigo-700 dark:text-white font-extrabold mt-1">{{ $vehicle->license_plate }}</p>
                            </div>
                            
                            <div class="py-6 space-y-4">
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-700 dark:text-gray-300 font-medium">{{ __('Tipe') }}</span>
                                    <span class="font-bold text-gray-900 dark:text-white">{{ $vehicle->type }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-700 dark:text-gray-300 font-medium">{{ __('Tahun') }}</span>
                                    <span class="font-bold text-gray-900 dark:text-white">{{ $vehicle->year }}</span>
                                </div>
                                @if(Auth::user()->role === 'admin')
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-700 dark:text-gray-300 font-medium">{{ __('Pemilik') }}</span>
                                        <span class="font-bold text-gray-900 dark:text-white">{{ $vehicle->user->name }}</span>
                                    </div>
                                @endif
                            </div>

                            <div class="pt-6 border-t border-gray-200 dark:border-gray-700 flex flex-col space-y-3">
                                <a href="{{ route('vehicles.edit', $vehicle) }}" class="flex justify-center items-center w-full px-4 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-800 dark:text-gray-100 rounded-lg font-bold transition">
                                    <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                                    {{ __('Ubah Data') }}
                                </a>
                                 <a href="{{ route('vehicles.index') }}" class="flex justify-center items-center w-full px-4 py-2 text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-200 font-semibold transition">
                                    {{ __('Kembali ke Daftar') }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Service History -->
                <div class="lg:col-span-2">
                     <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-2xl border border-gray-100 dark:border-gray-700">
                        <div class="p-6 border-b border-gray-100 dark:border-gray-700 flex flex-col sm:flex-row justify-between items-center bg-gray-50 dark:bg-gray-800/50">
                            <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100 flex items-center mb-4 sm:mb-0">
                                <svg class="w-6 h-6 mr-2 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                                {{ __('Riwayat Servis') }}
                            </h3>
                            <a href="{{ route('service-records.create', $vehicle) }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-full font-bold text-sm shadow-md hover:shadow-lg transition transform hover:-translate-y-0.5">
                                <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
                                {{ __('Catat Servis Baru') }}
                            </a>
                        </div>
                        
                        <div class="p-6">
                            @if($vehicle->serviceRecords->isEmpty())
                                <div class="text-center py-12">
                                     <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-100 dark:bg-gray-700 text-gray-400 mb-4">
                                        <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 011.414 1.414l5 5a1 1 0 011.414 1.414V19a2 2 0 01-2 2z" /></svg>
                                    </div>
                                    <p class="text-gray-500 dark:text-gray-400">{{ __('Belum ada riwayat servis untuk kendaraan ini.') }}</p>
                                </div>
                            @else
                                <div class="space-y-6">
                                    @foreach($vehicle->serviceRecords->sortByDesc('service_date') as $record)
                                        <div class="flex group">
                                            <!-- Timeline Line -->
                                            <div class="flex flex-col items-center mr-4">
                                                <div class="w-3 h-3 bg-indigo-500 rounded-full border-2 border-white dark:border-gray-800 shadow-sm"></div>
                                                <div class="w-0.5 h-full bg-indigo-100 dark:bg-gray-700 my-1 group-last:hidden"></div>
                                            </div>
                                            
                                            <!-- Content Card -->
                                            <div class="flex-1 pb-8 group-last:pb-0">
                                                <div class="bg-white dark:bg-gray-800 p-6 rounded-2xl border-2 border-gray-200 dark:border-gray-700 hover:border-indigo-500 dark:hover:border-indigo-400 transition shadow-sm">
                                                    
                                                    <!-- Header Row: Date & Status -->
                                                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-4 gap-2">
                                                        <div class="inline-flex items-center px-3 py-1.5 rounded-lg bg-indigo-100 dark:bg-indigo-900 border border-indigo-200 dark:border-indigo-700">
                                                            <svg class="w-5 h-5 mr-2 text-indigo-700 dark:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                                            <span class="text-sm font-black text-indigo-800 dark:text-white uppercase tracking-widest">
                                                                {{ $record->service_date->format('d M Y') }}
                                                            </span>
                                                        </div>
                                                        
                                                        <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-black uppercase tracking-wider border {{ $record->service_type === 'emergency' ? 'bg-red-100 text-red-800 border-red-200 dark:bg-red-900/40 dark:text-white dark:border-red-500' : 'bg-green-100 text-green-800 border-emerald-200 dark:bg-green-900/40 dark:text-white dark:border-green-500' }}">
                                                            {{ $record->service_type === 'emergency' ? 'Darurat' : 'Rutin' }}
                                                        </span>
                                                    </div>

                                                    <!-- Description -->
                                                    <div class="mb-6">
                                                        <h4 class="text-2xl font-black text-gray-900 dark:text-white leading-tight">
                                                            {{ $record->description }}
                                                        </h4>
                                                    </div>
                                                    
                                                    <!-- Footer: Cost & Actions -->
                                                    <div class="flex flex-col sm:flex-row justify-between items-end sm:items-center pt-4 border-t-2 border-gray-100 dark:border-gray-700 gap-4">
                                                        <div>
                                                            <span class="block text-xs font-bold text-gray-500 dark:text-gray-200 uppercase tracking-wider mb-1">{{ __('Total Biaya') }}</span>
                                                            <div class="text-3xl font-black text-gray-900 dark:text-white">
                                                                Rp {{ number_format($record->cost, 0, ',', '.') }}
                                                            </div>
                                                        </div>
                                                        <a href="{{ route('service-records.edit', $record) }}" class="w-full sm:w-auto inline-flex justify-center items-center px-6 py-3 bg-gray-100 dark:bg-gray-700 hover:bg-indigo-600 dark:hover:bg-indigo-500 text-gray-700 dark:text-white hover:text-white rounded-xl font-bold text-sm transition shadow-sm hover:shadow-md">
                                                            <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                                            {{ __('Ubah') }}
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
