<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            <i class="bi bi-calendar-check me-2"></i>{{ __('Absensi Saya') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            {{-- Status Absensi Hari Ini --}}
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow mb-6">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                            <i class="bi bi-clock me-2"></i>Status Absensi Hari Ini
                        </h3>
                        <span class="text-sm px-3 py-1 rounded-full font-medium
                            @if(!$todayAttendance || !$todayAttendance->check_in)
                                bg-orange-100 text-orange-700 dark:bg-orange-900/30 dark:text-orange-400
                            @elseif($todayAttendance && !$todayAttendance->check_out)
                                bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400
                            @else
                                bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400
                            @endif">
                            @if(!$todayAttendance || !$todayAttendance->check_in)
                                <i class="bi bi-clock me-1"></i>Belum Absen
                            @elseif($todayAttendance && !$todayAttendance->check_out)
                                <i class="bi bi-play-circle me-1"></i>Sedang Bekerja
                            @else
                                <i class="bi bi-check-circle me-1"></i>Sudah Pulang
                            @endif
                        </span>
                    </div>

                    {{-- Belum Absen Masuk --}}
                    @if(!$todayAttendance || !$todayAttendance->check_in)
                        <div class="text-center py-8">
                            <div class="w-20 h-20 mx-auto mb-4 rounded-full bg-orange-100 dark:bg-orange-900/30 flex items-center justify-center">
                                <i class="bi bi-clock text-orange-600 dark:text-orange-400 text-4xl"></i>
                            </div>
                            <p class="text-gray-600 dark:text-gray-400 mb-6">Silakan lakukan absen masuk</p>
                            
                            {{-- Info Jam Kerja --}}
                            <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4 mb-6 max-w-md mx-auto">
                                <p class="text-sm font-medium text-blue-800 dark:text-blue-300 mb-2">
                                    <i class="bi bi-info-circle me-1"></i>Jam Kerja Hari Ini
                                </p>
                                <p class="text-sm text-blue-700 dark:text-blue-400">
                                    <i class="bi bi-clock me-1"></i>Absen Masuk: <strong>07:00 - 10:00</strong>
                                </p>
                                <p class="text-sm text-blue-700 dark:text-blue-400 mt-1">
                                    <i class="bi bi-exclamation-triangle me-1"></i>Absen setelah jam 10:00 akan dianggap <strong>Terlambat</strong>
                                </p>
                            </div>

                            <form action="{{ route('absen.masuk') }}" method="POST">
                                @csrf
                                <button type="submit" class="px-8 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition transform hover:scale-105">
                                    <i class="bi bi-box-arrow-in-right me-2"></i>Absen Masuk
                                </button>
                            </form>
                        </div>
                    
                    {{-- Sudah Absen Masuk, Belum Absen Keluar --}}
                    @elseif($todayAttendance && !$todayAttendance->check_out)
                        <div class="text-center py-8">
                            <div class="w-20 h-20 mx-auto mb-4 rounded-full bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center">
                                <i class="bi bi-play-circle text-blue-600 dark:text-blue-400 text-4xl"></i>
                            </div>
                            <p class="text-gray-600 dark:text-gray-400 mb-2">Absen Masuk</p>
                            <p class="text-3xl font-bold text-gray-900 dark:text-gray-100">
                                {{ \Carbon\Carbon::parse($todayAttendance->check_in)->format('H:i') }}
                            </p>
                            
                            {{-- Status Terlambat --}}
                            @if($todayAttendance->is_late)
                                <span class="inline-block mt-2 px-3 py-1 bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400 rounded-full text-sm font-medium">
                                    <i class="bi bi-exclamation-triangle me-1"></i>Terlambat
                                </span>
                            @endif

                            {{-- Info Jam Pulang --}}
                            <div class="bg-purple-50 dark:bg-purple-900/20 border border-purple-200 dark:border-purple-800 rounded-lg p-4 mt-6 max-w-md mx-auto">
                                <p class="text-sm font-medium text-purple-800 dark:text-purple-300 mb-2">
                                    <i class="bi bi-info-circle me-1"></i>Info Absen Pulang
                                </p>
                                <p class="text-sm text-purple-700 dark:text-purple-400">
                                    <i class="bi bi-clock me-1"></i>Absen Keluar: <strong>Mulai jam 16:00</strong>
                                </p>
                                <p class="text-sm text-purple-700 dark:text-purple-400 mt-1">
                                    <i class="bi bi-stopwatch me-1"></i>Durasi kerja minimal: <strong>4 jam</strong>
                                </p>
                            </div>

                            <form action="{{ route('absen.keluar') }}" method="POST" class="mt-6">
                                @csrf
                                <button type="submit" class="px-8 py-3 bg-purple-600 text-white rounded-lg hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition transform hover:scale-105">
                                    <i class="bi bi-box-arrow-left me-2"></i>Absen Pulang
                                </button>
                            </form>
                        </div>
                    
                    {{-- Sudah Absen Keluar --}}
                    @else
                        <div class="text-center py-8">
                            <div class="w-20 h-20 mx-auto mb-4 rounded-full bg-green-100 dark:bg-green-900/30 flex items-center justify-center">
                                <i class="bi bi-check-circle-fill text-green-600 dark:text-green-400 text-4xl"></i>
                            </div>
                            <p class="text-gray-600 dark:text-gray-400 mb-2">Absensi Selesai</p>
                            <div class="grid grid-cols-2 gap-4 max-w-md mx-auto">
                                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Jam Masuk</p>
                                    <p class="text-xl font-bold text-gray-900 dark:text-gray-100">
                                        {{ \Carbon\Carbon::parse($todayAttendance->check_in)->format('H:i') }}
                                    </p>
                                </div>
                                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Jam Pulang</p>
                                    <p class="text-xl font-bold text-gray-900 dark:text-gray-100">
                                        {{ \Carbon\Carbon::parse($todayAttendance->check_out)->format('H:i') }}
                                    </p>
                                </div>
                            </div>
                            
                            {{-- Durasi Kerja --}}
                            @php
                                $checkIn = \Carbon\Carbon::parse($todayAttendance->check_in);
                                $checkOut = \Carbon\Carbon::parse($todayAttendance->check_out);
                                $durationHours = $checkIn->diffInHours($checkOut);
                                $durationMinutes = $checkIn->diffInMinutes($checkOut) % 60;
                            @endphp
                            <div class="mt-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-3 inline-block">
                                <p class="text-sm text-green-700 dark:text-green-400">
                                    <i class="bi bi-stopwatch me-1"></i>Durasi Kerja: 
                                    <strong>{{ $durationHours }} jam {{ $durationMinutes }} menit</strong>
                                </p>
                            </div>

                            <p class="text-gray-500 dark:text-gray-400 text-sm mt-4">Terima kasih telah bekerja hari ini!</p>
                        </div>
                    @endif
                </div>
            </div>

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

            {{-- Recent Attendance --}}
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow mb-6">
                <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                        <i class="bi bi-clock-history me-2"></i>Riwayat 7 Hari Terakhir
                    </h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Tanggal</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Jam Masuk</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Jam Keluar</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse($recentAttendances as $attendance)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                                        {{ $attendance->created_at->isoFormat('dddd, D MMMM Y') }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                                        {{ $attendance->check_in ? \Carbon\Carbon::parse($attendance->check_in)->format('H:i') : '-' }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                                        {{ $attendance->check_out ? \Carbon\Carbon::parse($attendance->check_out)->format('H:i') : '-' }}
                                    </td>
                                    <td class="px-4 py-3 text-sm">
                                        @if($attendance->check_out)
                                            <span class="px-2 py-1 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 rounded text-xs">
                                                <i class="bi bi-check-circle me-1"></i>Selesai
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
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                                        Belum ada riwayat absensi
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Work Schedule --}}
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow">
                <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                        <i class="bi bi-calendar-week me-2"></i>Jadwal Kerja Minggu Ini
                    </h3>
                </div>
                <div class="grid grid-cols-7 divide-x divide-gray-200 dark:divide-gray-700">
                    @foreach($workSchedule as $day)
                        <div class="p-3 text-center 
                            @if($day['is_holiday']) bg-red-50/20 dark:bg-red-900/20
                            @elseif($day['is_weekend']) bg-orange-50/20 dark:bg-orange-900/20
                            @elseif(!$day['is_workday']) bg-gray-50/20 dark:bg-gray-700/50 @endif">
                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400">{{ $day['day'] }}</p>
                            <p class="text-sm font-bold text-gray-900 dark:text-gray-100 mt-1">{{ \Carbon\Carbon::parse($day['date'])->format('d') }}</p>
                            @if($day['is_holiday'])
                                <span class="text-xs px-2 py-1 bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400 rounded mt-1 inline-block">Libur</span>
                            @elseif($day['is_weekend'])
                                <span class="text-xs px-2 py-1 bg-orange-100 dark:bg-orange-900/30 text-orange-700 dark:text-orange-400 rounded mt-1 inline-block">Weekend</span>
                            @elseif($day['is_workday'])
                                <span class="text-xs px-2 py-1 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 rounded mt-1 inline-block">Kerja</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>