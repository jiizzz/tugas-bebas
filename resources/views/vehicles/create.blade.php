<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Tambah Kendaraan Baru') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-2xl border border-gray-100 dark:border-gray-700">
                <div class="p-8">
                    <div class="flex items-center mb-8 border-b border-gray-100 dark:border-gray-700 pb-6">
                        <div class="w-12 h-12 bg-indigo-100 dark:bg-indigo-900 rounded-full flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-indigo-600 dark:text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ __('Tambah Kendaraan Baru') }}</h2>
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('Isi detail kendaraan Anda di bawah ini.') }}</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('vehicles.store') }}" class="space-y-6">
                        @csrf

                        <!-- License Plate -->
                        <div>
                            <x-input-label for="license_plate" :value="__('Plat Nomor')" />
                            <x-text-input id="license_plate" class="block mt-1 w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm" type="text" name="license_plate" :value="old('license_plate')" required autofocus placeholder="Contoh: B 1234 XYZ" />
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ __('Masukkan nomor polisi tanpa spasi berlebih.') }}</p>
                            <x-input-error :messages="$errors->get('license_plate')" class="mt-2" />
                        </div>

                        <!-- Brand -->
                        <div>
                            <x-input-label for="brand" :value="__('Merek')" />
                            <x-text-input id="brand" class="block mt-1 w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm" type="text" name="brand" :value="old('brand')" required placeholder="Contoh: Honda, Toyota, Yamaha" />
                            <x-input-error :messages="$errors->get('brand')" class="mt-2" />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Type -->
                            <div>
                                <x-input-label for="type" :value="__('Tipe Kendaraan')" />
                                <select id="type" name="type" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-lg shadow-sm" required>
                                    <option value="" disabled selected>{{ __('Pilih Tipe') }}</option>
                                    <option value="Motor" {{ old('type', request('type')) == 'Motor' ? 'selected' : '' }}>Motor</option>
                                    <option value="Mobil" {{ old('type') == 'Mobil' ? 'selected' : '' }}>Mobil</option>
                                    <option value="Truk" {{ old('type') == 'Truk' ? 'selected' : '' }}>Truk</option>
                                </select>
                                <x-input-error :messages="$errors->get('type')" class="mt-2" />
                            </div>

                            <!-- Year -->
                            <div>
                                <x-input-label for="year" :value="__('Tahun Pembuatan')" />
                                <x-text-input id="year" class="block mt-1 w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm" type="number" name="year" :value="old('year')" required placeholder="Contoh: 2023" />
                                <x-input-error :messages="$errors->get('year')" class="mt-2" />
                            </div>
                        </div>

                        <div class="flex items-center justify-end pt-6 border-t border-gray-100 dark:border-gray-700 mt-6">
                            <a class="px-4 py-2 text-sm font-medium text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 transition mr-3" href="{{ route('vehicles.index') }}">
                                {{ __('Batal') }}
                            </a>
                            <x-primary-button class="bg-indigo-600 hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-800 rounded-full px-8 py-3">
                                {{ __('Simpan Kendaraan') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
