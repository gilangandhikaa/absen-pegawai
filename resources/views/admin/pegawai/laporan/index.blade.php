<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            <i class="bi bi-file-text me-2"></i>{{ __('Laporan Absensi Saya') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            {{-- Statistics Cards --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 border-l-4 border-blue-500">
                    <p class="text-sm text-gray-600 dark:text-gray-400">Total Absen</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $stats['total'] }}</p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 border-l-4 border-green-500">
                    <p class="text-sm text-gray-600 dark:text-gray-400">Total Hadir</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $stats['hadir'] }}</p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 border-l-4 border-purple-500">
                    <p class="text-sm text-gray-600 dark:text-gray-400">Sudah Pulang</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $stats['sudah_pulang'] }}</p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 border-l-4 border-orange-500">
                    <p class="text-sm text-gray-600 dark:text-gray-400">Terlambat</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $stats['terlambat'] }}</p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 border-l-4 border-indigo-500">
                    <p class="text-sm text-gray-600 dark:text-gray-400">Kehadiran</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $stats['persentase'] }}%</p>
                </div>
            </div>

            {{-- Summary Card --}}
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow mb-6">
                <div class="p-4">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-3">
                        <i class="bi bi-graph-up me-2"></i>Ringkasan Periode
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-3">
                            <p class="text-sm text-gray-600 dark:text-gray-400 mb-1">Total Durasi Kerja</p>
                            <p class="text-xl font-bold text-gray-900 dark:text-gray-100">
                                {{ $summary['total_durasi']['hours'] }} jam {{ $summary['total_durasi']['minutes'] }} menit
                            </p>
                        </div>
                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-3">
                            <p class="text-sm text-gray-600 dark:text-gray-400 mb-1">Rata-rata Durasi/Hari</p>
                            <p class="text-xl font-bold text-gray-900 dark:text-gray-100">
                                {{ $summary['rata_rata']['hours'] }} jam {{ $summary['rata_rata']['minutes'] }} menit
                            </p>
                        </div>
                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-3">
                            <p class="text-sm text-gray-600 dark:text-gray-400 mb-1">Hari Kerja</p>
                            <p class="text-xl font-bold text-gray-900 dark:text-gray-100">
                                {{ $summary['total_hadir'] }} dari {{ $summary['total_hari'] }} hari
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Filter Card --}}
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow mb-6">
                <div class="p-4">
                    <form method="GET" action="{{ route('pegawai.laporan.index') }}" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Dari Tanggal</label>
                            <input type="date" name="date_from" value="{{ request('date_from') }}" 
                                   class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Sampai Tanggal</label>
                            <input type="date" name="date_to" value="{{ request('date_to') }}" 
                                   class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
                            <select name="status" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500">
                                <option value="">Semua Status</option>
                                <option value="hadir" {{ request('status') == 'hadir' ? 'selected' : '' }}>Hadir</option>
                                <option value="sudah_pulang" {{ request('status') == 'sudah_pulang' ? 'selected' : '' }}>Sudah Pulang</option>
                                <option value="belum_pulang" {{ request('status') == 'belum_pulang' ? 'selected' : '' }}>Belum Pulang</option>
                                <option value="belum_absen" {{ request('status') == 'belum_absen' ? 'selected' : '' }}>Belum Absen</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Terlambat</label>
                            <select name="terlambat" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500">
                                <option value="">Semua</option>
                                <option value="ya" {{ request('terlambat') == 'ya' ? 'selected' : '' }}>Ya</option>
                                <option value="tidak" {{ request('terlambat') == 'tidak' ? 'selected' : '' }}>Tidak</option>
                            </select>
                        </div>
                        <div class="flex items-end gap-2">
                            <button type="submit" class="flex-1 px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                                <i class="bi bi-search me-2"></i>Filter
                            </button>
                            <a href="{{ route('pegawai.laporan.index') }}" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-300">
                                <i class="bi bi-arrow-clockwise"></i>
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Data Absensi</h3>
                <div class="flex gap-2">
                    <a href="{{ route('pegawai.laporan.export.excel', request()->all()) }}" 
                       class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                        <i class="bi bi-file-earmark-excel me-2"></i>Export Excel
                    </a>
                    <a href="{{ route('pegawai.laporan.export.pdf', request()->all()) }}" 
                       class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                        <i class="bi bi-file-earmark-pdf me-2"></i>Export PDF
                    </a>
                    <a href="{{ route('pegawai.laporan.cetak', request()->all()) }}" target="_blank"
                       class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        <i class="bi bi-printer me-2"></i>Cetak
                    </a>
                    <a href="{{ route('pegawai.laporan.rekap-bulanan') }}"
                       class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700">
                        <i class="bi bi-calendar-month me-2"></i>Rekap Bulanan
                    </a>
                </div>
            </div>

            {{-- Table --}}
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">No</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Tanggal</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Jam Masuk</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Jam Keluar</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Durasi</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Status</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Terlambat</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse($attendances as $index => $attendance)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ $attendances->firstItem() + $index }}</td>
                                    <td class="px-4 py-3 text-sm">
                                        <p class="font-medium text-gray-900 dark:text-gray-100">{{ $attendance->created_at->isoFormat('dddd') }}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $attendance->created_at->format('d/m/Y') }}</p>
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                                        {{ $attendance->check_in ? \Carbon\Carbon::parse($attendance->check_in)->format('H:i') : '-' }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                                        {{ $attendance->check_out ? \Carbon\Carbon::parse($attendance->check_out)->format('H:i') : '-' }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                                        @if($attendance->check_in && $attendance->check_out)
                                            @php
                                                $checkIn = \Carbon\Carbon::parse($attendance->check_in);
                                                $checkOut = \Carbon\Carbon::parse($attendance->check_out);
                                                $hours = $checkIn->diffInHours($checkOut);
                                                $minutes = $checkIn->diffInMinutes($checkOut) % 60;
                                            @endphp
                                            {{ $hours }}j {{ $minutes }}m
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-sm">
                                        @if($attendance->leave_type)
                                            <span class="px-2 py-1 bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-400 rounded text-xs capitalize">
                                                <i class="bi bi-calendar-x me-1"></i>{{ $attendance->leave_type }}
                                            </span>
                                        @elseif($attendance->check_out)
                                            <span class="px-2 py-1 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 rounded text-xs">
                                                <i class="bi bi-check-circle me-1"></i>Sudah Pulang
                                            </span>
                                        @elseif($attendance->check_in)
                                            <span class="px-2 py-1 bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 rounded text-xs">
                                                <i class="bi bi-play-circle me-1"></i>Hadir
                                            </span>
                                        @else
                                            <span class="px-2 py-1 bg-gray-200 dark:bg-gray-600 text-gray-700 dark:text-gray-300 rounded text-xs">
                                                <i class="bi bi-x-circle me-1"></i>Belum Absen
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-sm">
                                        @if($attendance->is_late)
                                            <span class="px-2 py-1 bg-orange-100 dark:bg-orange-900/30 text-orange-700 dark:text-orange-400 rounded text-xs">
                                                <i class="bi bi-exclamation-triangle me-1"></i>Ya
                                            </span>
                                        @else
                                            <span class="px-2 py-1 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 rounded text-xs">
                                                <i class="bi bi-check-circle me-1"></i>Tidak
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-sm">
                                        <a href="{{ route('pegawai.laporan.show', $attendance) }}" 
                                           class="px-3 py-1 bg-indigo-500 text-white rounded hover:bg-indigo-600 text-xs"
                                           title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                                        <i class="bi bi-inbox text-3xl mb-2"></i>
                                        <p>Tidak ada data absensi</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                {{-- Pagination --}}
                <div class="px-4 py-3 bg-gray-50 dark:bg-gray-700 border-t border-gray-200 dark:border-gray-700">
                    {{ $attendances->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>