<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Ubah Catatan Servis') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
             <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-2xl border border-gray-100 dark:border-gray-700">
                <div class="p-8">
                     <div class="flex items-center mb-8 border-b border-gray-100 dark:border-gray-700 pb-6">
                        <div class="w-12 h-12 bg-orange-100 dark:bg-orange-900 rounded-full flex items-center justify-center mr-4">
                             <svg class="w-6 h-6 text-orange-600 dark:text-orange-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ __('Ubah Catatan Servis') }}</h2>
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('Perbarui detail riwayat servis ini.') }}</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('service-records.update', $serviceRecord) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Service Date -->
                            <div>
                                <x-input-label for="service_date" :value="__('Tanggal Servis')" />
                                <x-text-input id="service_date" class="block mt-1 w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm" type="date" name="service_date" :value="old('service_date', $serviceRecord->service_date->format('Y-m-d'))" required />
                                <x-input-error :messages="$errors->get('service_date')" class="mt-2" />
                            </div>

                            <!-- Service Type -->
                            <div>
                                <x-input-label for="service_type" :value="__('Tipe Servis')" />
                                <select id="service_type" name="service_type" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-lg shadow-sm" required>
                                    <option value="routine" {{ old('service_type', $serviceRecord->service_type) == 'routine' ? 'selected' : '' }}>Servis Rutin</option>
                                    <option value="emergency" {{ old('service_type', $serviceRecord->service_type) == 'emergency' ? 'selected' : '' }}>Darurat</option>
                                </select>
                                <x-input-error :messages="$errors->get('service_type')" class="mt-2" />
                            </div>
                        </div>

                         <!-- Cost -->
                        <div>
                            <x-input-label for="cost" :value="__('Biaya (Rp)')" />
                             <div class="relative mt-1 rounded-md shadow-sm">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                  <span class="text-gray-500 sm:text-sm">Rp</span>
                                </div>
                                <x-text-input id="cost" class="block w-full rounded-lg border-gray-300 pl-10 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm" type="number" name="cost" :value="old('cost', $serviceRecord->cost)" required />
                            </div>
                            <x-input-error :messages="$errors->get('cost')" class="mt-2" />
                        </div>
                        
                         <!-- Next Service Date -->
                        <div>
                            <x-input-label for="next_service_date" :value="__('Jadwal Servis Berikutnya')" />
                            <x-text-input id="next_service_date" class="block mt-1 w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm" type="date" name="next_service_date" :value="old('next_service_date', $serviceRecord->next_service_date?->format('Y-m-d'))" />
                            <x-input-error :messages="$errors->get('next_service_date')" class="mt-2" />
                        </div>

                        <!-- Description -->
                        <div>
                            <x-input-label for="description" :value="__('Keterangan')" />
                            <textarea id="description" name="description" rows="3" class="block mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 shadow-sm" required>{{ old('description', $serviceRecord->description) }}</textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end pt-6 border-t border-gray-100 dark:border-gray-700 mt-6">
                             <a class="px-4 py-2 text-sm font-medium text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 transition mr-3" href="{{ route('vehicles.show', $serviceRecord->vehicle) }}">
                                {{ __('Batal') }}
                            </a>
                            <x-primary-button class="bg-indigo-600 hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-800 rounded-full px-8 py-3">
                                {{ __('Perbarui') }}
                            </x-primary-button>
                        </div>
                    </form>
                    
                    <div class="mt-6 pt-6 border-t border-gray-100 dark:border-gray-700">
                         <form method="POST" action="{{ route('service-records.destroy', $serviceRecord) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus catatan servis ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 text-sm font-medium flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                {{ __('Hapus Catatan Servis Ini') }}
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
