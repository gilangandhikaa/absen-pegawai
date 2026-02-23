<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            <i class="bi bi-eye me-2"></i>{{ __('Detail Absensi') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
                <div class="p-6">
                    <div class="mb-6">
                        <a href="{{ route('pegawai.laporan.index') }}" 
                           class="inline-flex items-center text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-300">
                            <i class="bi bi-arrow-left me-2"></i>Kembali ke Laporan
                        </a>
                    </div>

                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Tanggal
                            </label>
                            <p class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                {{ $attendance->created_at->isoFormat('dddd, D MMMM Y') }}
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Pegawai
                            </label>
                            <p class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                {{ auth()->user()->name }}
                            </p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                {{ auth()->user()->email }}
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Jam Masuk
                            </label>
                            <p class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                {{ $attendance->check_in ? \Carbon\Carbon::parse($attendance->check_in, 'Asia/Jakarta')->format('H:i') : '-' }}
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Jam Keluar
                            </label>
                            <p class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                {{ $attendance->check_out ? \Carbon\Carbon::parse($attendance->check_out, 'Asia/Jakarta')->format('H:i') : '-' }}
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Status
                            </label>
                            @if($attendance->check_out)
                                <span class="px-3 py-1 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 rounded">
                                    <i class="bi bi-check-circle me-1"></i>Sudah Pulang
                                </span>
                            @elseif($attendance->check_in)
                                <span class="px-3 py-1 bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 rounded">
                                    <i class="bi bi-play-circle me-1"></i>Hadir
                                </span>
                            @else
                                <span class="px-3 py-1 bg-gray-200 dark:bg-gray-600 text-gray-700 dark:text-gray-300 rounded">
                                    <i class="bi bi-x-circle me-1"></i>Tidak Hadir
                                </span>
                            @endif
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Terlambat
                            </label>
                            @if($attendance->is_late)
                                <span class="px-3 py-1 bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400 rounded">
                                    <i class="bi bi-exclamation-triangle me-1"></i>Ya
                                </span>
                            @else
                                <span class="px-3 py-1 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 rounded">
                                    <i class="bi bi-check-circle me-1"></i>Tidak
                                </span>
                            @endif
                        </div>
                    </div>

                    @if($attendance->check_in && $attendance->check_out)
                        <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Durasi Kerja
                            </label>
                            @php
                                $checkIn = \Carbon\Carbon::parse($attendance->check_in, 'Asia/Jakarta');
                                $checkOut = \Carbon\Carbon::parse($attendance->check_out, 'Asia/Jakarta');
                                $durationHours = $checkIn->diffInHours($checkOut);
                                $durationMinutes = $checkIn->diffInMinutes($checkOut) % 60;
                            @endphp
                            <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                                {{ $durationHours }} jam {{ $durationMinutes }} menit
                            </p>
                        </div>
                    @endif

                    @if($attendance->notes)
                        <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Keterangan
                            </label>
                            <p class="text-gray-900 dark:text-gray-100">{{ $attendance->notes }}</p>
                        </div>
                    @endif

                    <div class="mt-8 pt-6 border-t border-gray-200 dark:border-gray-700 flex justify-end">
                        <a href="{{ route('pegawai.laporan.index') }}" 
                           class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500">
                            Tutup
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>