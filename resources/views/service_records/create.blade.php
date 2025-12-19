<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                            <h3 class="text-lg font-medium">Servis untuk: {{ $vehicle->brand }} {{ $vehicle->type }} ({{ $vehicle->license_plate }})</h3>
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-2xl border border-gray-100 dark:border-gray-700">
                <div class="p-8">
                     <div class="flex items-center mb-8 border-b border-gray-100 dark:border-gray-700 pb-6">
                        <div class="w-12 h-12 bg-emerald-100 dark:bg-emerald-900 rounded-full flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-emerald-600 dark:text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ __('Catat Servis Baru') }}</h2>
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('Untuk kendaraan:') }} <span class="font-semibold text-indigo-600 dark:text-indigo-400">{{ $vehicle->brand }} {{ $vehicle->type }} ({{ $vehicle->license_plate }})</span></p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('service-records.store', $vehicle) }}" class="space-y-6">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Service Date -->
                            <div>
                                <x-input-label for="service_date" :value="__('Tanggal Servis')" />
                                <x-text-input id="service_date" class="block mt-1 w-full rounded-lg border-gray-300 focus:border-emerald-500 focus:ring-emerald-500 shadow-sm" type="date" name="service_date" :value="old('service_date', date('Y-m-d'))" required />
                                <x-input-error :messages="$errors->get('service_date')" class="mt-2" />
                            </div>

                            <!-- Service Type -->
                            <div>
                                <x-input-label for="service_type" :value="__('Tipe Servis')" />
                                <select id="service_type" name="service_type" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-emerald-500 dark:focus:border-emerald-600 focus:ring-emerald-500 dark:focus:ring-emerald-600 rounded-lg shadow-sm" required>
                                    <option value="routine" {{ old('service_type') == 'routine' ? 'selected' : '' }}>Servis Rutin (Ganti Oli, Tune up)</option>
                                    <option value="emergency" {{ old('service_type') == 'emergency' ? 'selected' : '' }}>Perbaikan Darurat / Kerusakan</option>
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
                                <x-text-input id="cost" class="block w-full rounded-lg border-gray-300 pl-10 focus:border-emerald-500 focus:ring-emerald-500 shadow-sm" type="number" name="cost" :value="old('cost')" required placeholder="0" />
                            </div>
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ __('Masukkan total biaya yang Anda keluarkan.') }}</p>
                            <x-input-error :messages="$errors->get('cost')" class="mt-2" />
                        </div>
                        
                         <!-- Next Service Date -->
                        <div>
                            <x-input-label for="next_service_date" :value="__('Jadwal Servis Berikutnya (Opsional)')" />
                            <x-text-input id="next_service_date" class="block mt-1 w-full rounded-lg border-gray-300 focus:border-emerald-500 focus:ring-emerald-500 shadow-sm" type="date" name="next_service_date" :value="old('next_service_date')" />
                             <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ __('Kosongkan jika tidak tahu.') }}</p>
                            <x-input-error :messages="$errors->get('next_service_date')" class="mt-2" />
                        </div>

                        <!-- Description -->
                        <div>
                            <x-input-label for="description" :value="__('Keterangan Pengerjaan')" />
                            <textarea id="description" name="description" rows="3" class="block mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-emerald-500 dark:focus:border-emerald-600 focus:ring-emerald-500 dark:focus:ring-emerald-600 shadow-sm" required placeholder="Contoh: Ganti Oli Mesin, Kampas Rem Depan, Tambal Ban">{{ old('description') }}</textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end pt-6 border-t border-gray-100 dark:border-gray-700 mt-6">
                            <a class="px-4 py-2 text-sm font-medium text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 transition mr-3" href="{{ route('vehicles.index') }}">
                                {{ __('Batal') }}
                            </a>
                            <x-primary-button class="bg-emerald-600 hover:bg-emerald-700 focus:bg-emerald-700 active:bg-emerald-800 rounded-full px-8 py-3">
                                {{ __('Simpan Riwayat Servis') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
