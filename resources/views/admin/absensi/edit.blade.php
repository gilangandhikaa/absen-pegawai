<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            <i class="bi bi-pencil me-2"></i>{{ __('Edit Absensi') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
                <div class="p-6">
                    <div class="mb-6">
                        <a href="{{ route('admin.absensi.index') }}" 
                           class="inline-flex items-center text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-300">
                            <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar
                        </a>
                    </div>

                    <form action="{{ route('admin.absensi.update', $attendance) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-2 gap-6">
                            <div>
                                <label for="check_in" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Jam Masuk
                                </label>
                                <input type="time" id="check_in" name="check_in" 
                                       value="{{ old('check_in', $attendance->check_in ? \Carbon\Carbon::parse($attendance->check_in, 'Asia/Jakarta')->format('H:i') : '') }}"
                                       class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:text-white">
                                @error('check_in')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="check_out" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Jam Keluar
                                </label>
                                <input type="time" id="check_out" name="check_out" 
                                       value="{{ old('check_out', $attendance->check_out ? \Carbon\Carbon::parse($attendance->check_out, 'Asia/Jakarta')->format('H:i') : '') }}"
                                       class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:text-white">
                                @error('check_out')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="is_late" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Status Terlambat
                                </label>
                                <select id="is_late" name="is_late" 
                                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:text-white">
                                    <option value="0" {{ old('is_late', $attendance->is_late) == false ? 'selected' : '' }}>Tidak Terlambat</option>
                                    <option value="1" {{ old('is_late', $attendance->is_late) == true ? 'selected' : '' }}>Terlambat</option>
                                </select>
                            </div>
                            <div>
                                <label for="notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Keterangan
                                </label>
                                <input type="text" id="notes" name="notes" 
                                       value="{{ old('notes', $attendance->notes) }}"
                                       placeholder="Keterangan tambahan..."
                                       class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:text-white">
                            </div>
                        </div>

                        <div class="mt-8 pt-6 border-t border-gray-200 dark:border-gray-700 flex justify-end space-x-3">
                            <a href="{{ route('admin.absensi.index') }}" 
                               class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500">
                                Batal
                            </a>
                            <button type="submit" 
                                    class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                <i class="bi bi-save me-2"></i>Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>