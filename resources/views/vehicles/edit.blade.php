<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Ubah Kendaraan') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-2xl border border-gray-100 dark:border-gray-700">
                <div class="p-8">
                     <div class="flex items-center mb-8 border-b border-gray-100 dark:border-gray-700 pb-6">
                        <div class="w-12 h-12 bg-amber-100 dark:bg-amber-900 rounded-full flex items-center justify-center mr-4">
                             <svg class="w-6 h-6 text-amber-600 dark:text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ __('Ubah Data Kendaraan') }}</h2>
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('Perbarui informasi kendaraan Anda.') }}</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('vehicles.update', $vehicle) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- License Plate -->
                         <div>
                            <x-input-label for="license_plate" :value="__('Plat Nomor')" />
                            <x-text-input id="license_plate" class="block mt-1 w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm" type="text" name="license_plate" :value="old('license_plate', $vehicle->license_plate)" required autofocus />
                            <x-input-error :messages="$errors->get('license_plate')" class="mt-2" />
                        </div>

                        <!-- Brand -->
                         <div>
                            <x-input-label for="brand" :value="__('Merek')" />
                            <x-text-input id="brand" class="block mt-1 w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm" type="text" name="brand" :value="old('brand', $vehicle->brand)" required />
                            <x-input-error :messages="$errors->get('brand')" class="mt-2" />
                        </div>

                         <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Type -->
                            <div>
                                <x-input-label for="type" :value="__('Tipe Kendaraan')" />
                                 <select id="type" name="type" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-lg shadow-sm" required>
                                    <option value="Motor" {{ old('type', $vehicle->type) == 'Motor' ? 'selected' : '' }}>Motor</option>
                                    <option value="Mobil" {{ old('type', $vehicle->type) == 'Mobil' ? 'selected' : '' }}>Mobil</option>
                                    <option value="Truk" {{ old('type', $vehicle->type) == 'Truk' ? 'selected' : '' }}>Truk</option>
                                </select>
                                <x-input-error :messages="$errors->get('type')" class="mt-2" />
                            </div>

                            <!-- Year -->
                            <div>
                                <x-input-label for="year" :value="__('Tahun Pembuatan')" />
                                <x-text-input id="year" class="block mt-1 w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm" type="number" name="year" :value="old('year', $vehicle->year)" required />
                                <x-input-error :messages="$errors->get('year')" class="mt-2" />
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-6 border-t border-gray-100 dark:border-gray-700 mt-6">
                            <button type="button" class="text-red-500 hover:text-red-700 text-sm font-medium" onclick="confirmDelete()">
                                {{ __('Hapus Kendaraan') }}
                            </button>
                            
                            <div class="flex items-center">
                                <a class="px-4 py-2 text-sm font-medium text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 transition mr-3" href="{{ route('vehicles.index') }}">
                                    {{ __('Batal') }}
                                </a>
                                <x-primary-button class="bg-indigo-600 hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-800 rounded-full px-8 py-3">
                                    {{ __('Perbarui Kendaraan') }}
                                </x-primary-button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <form id="delete-form" method="POST" action="{{ route('vehicles.destroy', $vehicle) }}" class="hidden">
        @csrf
        @method('DELETE')
    </form>
    
    <script>
        function confirmDelete() {
            if (confirm('Yakin ingin menghapus kendaraan ini? Data yang dihapus tidak bisa dikembalikan.')) {
                document.getElementById('delete-form').submit();
            }
        }
    </script>
</x-app-layout>
