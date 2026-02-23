<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            <a href="{{ route('admin.pegawai.index') }}" class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300">
                <i class="bi bi-arrow-left me-2"></i>Data Pegawai
            </a>
            <span class="text-gray-500 dark:text-gray-400 mx-2">/</span>
            <span class="text-gray-600 dark:text-gray-300">Detail Pegawai</span>
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            {{-- Alert Messages --}}
            @if(session('success'))
                <div class="mb-6 bg-green-100 dark:bg-green-900/30 border border-green-400 dark:border-green-700 text-green-700 dark:text-green-300 px-4 py-3 rounded-lg" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 bg-red-100 dark:bg-red-900/30 border border-red-400 dark:border-red-700 text-red-700 dark:text-red-300 px-4 py-3 rounded-lg" role="alert">
                    <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
                </div>
            @endif

            {{-- Card Detail Pegawai --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg border border-gray-200 dark:border-gray-700">
                <div class="p-6">
                    <div class="flex items-start justify-between mb-6">
                        <div class="flex items-start gap-4">
                            <div class="flex-shrink-0">
                                @if($pegawai->hasProfilePicture())
                                    <img src="{{ $pegawai->profile_picture_url }}" alt="{{ $pegawai->name }}" class="h-24 w-24 rounded-full object-cover border-4 border-blue-500">
                                @else
                                    <div class="h-24 w-24 rounded-full bg-blue-500 flex items-center justify-center text-white font-bold text-3xl border-4 border-blue-500">
                                        {{ strtoupper(substr($pegawai->name, 0, 1)) }}
                                    </div>
                                @endif
                            </div>
                            <div>
                                <h3 class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $pegawai->name }}</h3>
                                <p class="text-gray-600 dark:text-gray-400">{{ $pegawai->email }}</p>
                                <div class="flex items-center gap-2 mt-2">
                                    <span class="px-3 py-1 text-sm font-semibold rounded-full bg-{{ $pegawai->role === 'admin' ? 'red' : 'green' }}-500 text-white">
                                        {{ $pegawai->role_label }}
                                    </span>
                                    <span class="px-3 py-1 text-sm font-semibold rounded-full bg-{{ $pegawai->is_active ? 'green' : 'gray' }}-500 text-white">
                                        <i class="bi bi-{{ $pegawai->is_active ? 'check-circle' : 'x-circle' }} me-1"></i>
                                        {{ $pegawai->status_label }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="flex gap-2">
                            <a href="{{ route('admin.pegawai.edit', $pegawai) }}" 
                               class="px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition">
                                <i class="bi bi-pencil-square me-1"></i>Edit
                            </a>
                            <a href="{{ route('admin.pegawai.index') }}" 
                               class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition">
                                <i class="bi bi-arrow-left me-1"></i>Kembali
                            </a>
                        </div>
                    </div>

                    {{-- Divider --}}
                    <hr class="my-6 border-gray-200 dark:border-gray-700">

                    {{-- Detail Information --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Personal Info -->
                        <div>
                            <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-4 pb-2 border-b border-gray-200 dark:border-gray-700">
                                <i class="bi bi-person me-2"></i>Informasi Pribadi
                            </h4>

                            <div class="space-y-3">
                                <div class="flex items-start">
                                    <i class="bi bi-envelope text-gray-400 dark:text-gray-500 mt-1 me-3"></i>
                                    <div>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">Email</p>
                                        <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $pegawai->email }}</p>
                                    </div>
                                </div>

                                <div class="flex items-start">
                                    <i class="bi bi-telephone text-gray-400 dark:text-gray-500 mt-1 me-3"></i>
                                    <div>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">Telepon</p>
                                        <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $pegawai->phone ?? '-' }}</p>
                                    </div>
                                </div>

                                <div class="flex items-start">
                                    <i class="bi bi-geo-alt text-gray-400 dark:text-gray-500 mt-1 me-3"></i>
                                    <div>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">Alamat</p>
                                        <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $pegawai->address ?? '-' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Account Info -->
                        <div>
                            <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-4 pb-2 border-b border-gray-200 dark:border-gray-700">
                                <i class="bi bi-shield-check me-2"></i>Informasi Akun
                            </h4>

                            <div class="space-y-3">
                                <div class="flex items-start">
                                    <i class="bi bi-calendar-check text-gray-400 dark:text-gray-500 mt-1 me-3"></i>
                                    <div>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">Terdaftar Sejak</p>
                                        <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $pegawai->created_at->format('d F Y') }}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $pegawai->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>

                                <div class="flex items-start">
                                    <i class="bi bi-clock-history text-gray-400 dark:text-gray-500 mt-1 me-3"></i>
                                    <div>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">Terakhir Login</p>
                                        <p class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                            @if($pegawai->last_login_at)
                                                {{ $pegawai->last_login_at->format('d/m/Y H:i') }}
                                                <span class="text-xs text-gray-500">({{ $pegawai->last_login_at->diffForHumans() }})</span>
                                            @else
                                                Belum pernah login
                                            @endif
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-start">
                                    <i class="bi bi-check-circle text-gray-400 dark:text-gray-500 mt-1 me-3"></i>
                                    <div>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">Status Email</p>
                                        <p class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                            @if($pegawai->email_verified_at)
                                                <span class="text-green-600 dark:text-green-400">
                                                    <i class="bi bi-check-circle-fill me-1"></i>Verified
                                                </span>
                                            @else
                                                <span class="text-red-600 dark:text-red-400">
                                                    <i class="bi bi-x-circle-fill me-1"></i>Belum Verifikasi
                                                </span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Divider --}}
                    <hr class="my-6 border-gray-200 dark:border-gray-700">

                    {{-- Statistics --}}
                    <div>
                        <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-4 pb-2 border-b border-gray-200 dark:border-gray-700">
                            <i class="bi bi-bar-chart me-2"></i>Statistik Absensi
                        </h4>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                                <p class="text-xs text-blue-600 dark:text-blue-300 mb-1">Total Absen</p>
                                <p class="text-2xl font-bold text-blue-800 dark:text-blue-200">{{ $pegawai->attendances->count() }}</p>
                            </div>

                            <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-4">
                                <p class="text-xs text-green-600 dark:text-green-300 mb-1">Hadir</p>
                                <p class="text-2xl font-bold text-green-800 dark:text-green-200">
                                    {{ $pegawai->attendances()->whereNotNull('jam_masuk')->count() }}
                                </p>
                            </div>

                            <div class="bg-orange-50 dark:bg-orange-900/20 border border-orange-200 dark:border-orange-800 rounded-lg p-4">
                                <p class="text-xs text-orange-600 dark:text-orange-300 mb-1">Terlambat</p>
                                <p class="text-2xl font-bold text-orange-800 dark:text-orange-200">
                                    {{ $pegawai->attendances()->where('is_late', true)->count() }}
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Recent Attendance --}}
                    @if($pegawai->attendances->count() > 0)
                        <div class="mt-6">
                            <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-4 pb-2 border-b border-gray-200 dark:border-gray-700">
                                <i class="bi bi-clock-history me-2"></i>Riwayat Absensi Terbaru
                            </h4>

                            <div class="space-y-3">
                                @foreach($pegawai->attendances()->latest()->take(5)->get() as $attendance)
                                    <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                        <div>
                                            <p class="font-medium text-gray-900 dark:text-gray-100">
                                                {{ \Carbon\Carbon::parse($attendance->created_at)->locale('id')->isoFormat('dddd, D MMMM Y') }}
                                            </p>
                                            <div class="flex gap-3 mt-1">
                                                <span class="text-sm text-gray-600 dark:text-gray-400">
                                                    <i class="bi bi-box-arrow-in-right me-1"></i>Masuk: {{ $attendance->jam_masuk ? \Carbon\Carbon::createFromFormat('H:i:s', $attendance->jam_masuk)->format('H:i') : '-' }}
                                                </span>
                                                <span class="text-sm text-gray-600 dark:text-gray-400">
                                                    <i class="bi bi-box-arrow-left me-1"></i>Keluar: {{ $attendance->jam_keluar ? \Carbon\Carbon::createFromFormat('H:i:s', $attendance->jam_keluar)->format('H:i') : '-' }}
                                                </span>
                                            </div>
                                        </div>
                                        @if($attendance->jam_keluar)
                                            <span class="text-xs px-3 py-1 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300 rounded">
                                                Selesai
                                            </span>
                                        @elseif($attendance->jam_masuk)
                                            <span class="text-xs px-3 py-1 bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 rounded">
                                                Hadir
                                            </span>
                                        @else
                                            <span class="text-xs px-3 py-1 bg-gray-200 dark:bg-gray-600 text-gray-700 dark:text-gray-300 rounded">
                                                Tidak Hadir
                                            </span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>