<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            <i class="bi bi-file-earmark-text me-2"></i>{{ __('Laporan Absensi Saya') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            {{-- Statistics Cards --}}
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 border-l-4 border-blue-500">
                    <p class="text-sm text-gray-600 dark:text-gray-400">Total Hadir</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $stats['hadir'] }}</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Bulan ini</p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 border-l-4 border-green-500">
                    <p class="text-sm text-gray-600 dark:text-gray-400">Selesai Kerja</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $stats['sudah_pulang'] }}</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Bulan ini</p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 border-l-4 border-orange-500">
                    <p class="text-sm text-gray-600 dark:text-gray-400">Terlambat</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $stats['terlambat'] }}</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Bulan ini</p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 border-l-4 border-purple-500">
                    <p class="text-sm text-gray-600 dark:text-gray-400">Persentase</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $stats['persentase'] }}%</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Kehadiran</p>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="mb-6 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                    <i class="bi bi-list me-2"></i>Riwayat Absensi
                </h3>
                <div class="space-x-2">
                    <a href="{{ route('pegawai.laporan.export.excel') }}" 
                       class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <i class="bi bi-file-earmark-excel me-2"></i>Export Excel
                    </a>
                    <a href="{{ route('pegawai.laporan.export.pdf') }}" 
                       class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500">
                        <i class="bi bi-file-earmark-pdf me-2"></i>Export PDF
                    </a>
                </div>
            </div>

            {{-- Table --}}
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Tanggal</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Jam Masuk</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Jam Keluar</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Status</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse($attendances as $attendance)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                                        {{ $attendance->created_at->isoFormat('dddd, D MMMM Y') }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                                        {{ $attendance->check_in ? \Carbon\Carbon::parse($attendance->check_in, 'Asia/Jakarta')->format('H:i') : '-' }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                                        {{ $attendance->check_out ? \Carbon\Carbon::parse($attendance->check_out, 'Asia/Jakarta')->format('H:i') : '-' }}
                                    </td>
                                    <td class="px-4 py-3 text-sm">
                                        @if($attendance->check_out)
                                            <span class="px-2 py-1 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 rounded text-xs">
                                                <i class="bi bi-check-circle me-1"></i>Sudah Pulang
                                            </span>
                                        @elseif($attendance->check_in)
                                            <span class="px-2 py-1 bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 rounded text-xs">
                                                <i class="bi bi-play-circle me-1"></i>Hadir
                                            </span>
                                        @else
                                            <span class="px-2 py-1 bg-gray-200 dark:bg-gray-600 text-gray-700 dark:text-gray-300 rounded text-xs">
                                                <i class="bi bi-x-circle me-1"></i>Tidak Hadir
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-sm">
                                        <a href="{{ route('pegawai.laporan.show', $attendance) }}" 
                                           class="px-3 py-1 bg-indigo-600 text-white rounded hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                            <i class="bi bi-eye me-1"></i>Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                                        <i class="bi bi-inbox me-2"></i>Belum ada data absensi
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if($attendances->hasPages())
                    <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700">
                        {{ $attendances->links() }}
                    </div>
                @endif
            </div>

            {{-- Quick Navigation --}}
            <div class="mt-6 text-center">
                <a href="{{ route('pegawai.absensi.index') }}" 
                   class="inline-flex items-center text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-300">
                    <i class="bi bi-arrow-left me-2"></i>Kembali ke Halaman Absensi
                </a>
            </div>
        </div>
    </div>
</x-app-layout>