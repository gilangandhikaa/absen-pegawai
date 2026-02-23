<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            <i class="fas fa-users me-2"></i>{{ __('Data Pegawai') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            {{-- Stats Cards --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 border-l-4 border-blue-500 stat-card">
                    <p class="text-sm text-gray-600 dark:text-gray-400">Total Pegawai</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $stats['total'] }}</p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 border-l-4 border-green-500 stat-card">
                    <p class="text-sm text-gray-600 dark:text-gray-400">Aktif</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $stats['active'] }}</p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 border-l-4 border-red-500 stat-card">
                    <p class="text-sm text-gray-600 dark:text-gray-400">Nonaktif</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $stats['inactive'] }}</p>
                </div>
            </div>

            {{-- Filter & Actions --}}
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow mb-6">
                <div class="p-4">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                        <div class="flex flex-wrap gap-2">
                            <a href="{{ route('admin.pegawai.create') }}" 
                               class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 flex items-center transition-colors">
                                <i class="fas fa-plus-circle me-2"></i>Tambah Pegawai
                            </a>
                            <a href="{{ route('admin.pegawai.export.excel') }}" 
                               class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 flex items-center transition-colors">
                                <i class="fas fa-file-excel me-2"></i>Export Excel
                            </a>
                            <a href="{{ route('admin.pegawai.export.pdf') }}" 
                               class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 flex items-center transition-colors">
                                <i class="fas fa-file-pdf me-2"></i>Export PDF
                            </a>
                        </div>
                        
                        <div class="flex gap-2">
                            <form method="GET" action="{{ route('admin.pegawai.index') }}" class="flex gap-2">
                                <select name="status" class="px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200">
                                    <option value="">Semua Status</option>
                                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                                </select>
                                <input type="text" name="search" placeholder="Cari nama/email..." 
                                       value="{{ request('search') }}"
                                       class="px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200"
                                       style="min-width: 200px;">
                                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors">
                                    <i class="fas fa-search"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Table --}}
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">No</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Nama</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Email</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Telepon</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Status</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse($pegawais as $index => $pegawai)
                                <tr class="table-row hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ $pegawais->firstItem() + $index }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100 font-medium">{{ $pegawai->name }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ $pegawai->email }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ $pegawai->phone ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm">
                                        @if($pegawai->is_active)
                                            <span class="px-2 py-1 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 rounded-full text-xs font-semibold flex items-center w-fit gap-1">
                                                <i class="fas fa-check-circle"></i>Aktif
                                            </span>
                                        @else
                                            <span class="px-2 py-1 bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400 rounded-full text-xs font-semibold flex items-center w-fit gap-1">
                                                <i class="fas fa-times-circle"></i>Nonaktif
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-sm">
                                        <div class="flex gap-2">
                                            <a href="{{ route('admin.pegawai.show', $pegawai) }}" 
                                               class="w-8 h-8 flex items-center justify-center bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors shadow-sm"
                                               title="Detail">
                                                <i class="fas fa-eye text-xs"></i>
                                            </a>
                                            <a href="{{ route('admin.pegawai.edit', $pegawai) }}" 
                                               class="w-8 h-8 flex items-center justify-center bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition-colors shadow-sm"
                                               title="Edit">
                                                <i class="fas fa-pencil-alt text-xs"></i>
                                            </a>
                                            <form action="{{ route('admin.pegawai.toggle-active', $pegawai) }}" method="POST" class="inline">
                                                @csrf
                                                @method('POST')
                                                <button type="submit" 
                                                        class="w-8 h-8 flex items-center justify-center {{ $pegawai->is_active ? 'bg-red-500 hover:bg-red-600' : 'bg-green-500 hover:bg-green-600' }} text-white rounded-lg transition-colors shadow-sm"
                                                        title="{{ $pegawai->is_active ? 'Nonaktifkan' : 'Aktifkan' }}"
                                                        onclick="return confirm('Apakah Anda yakin?')">
                                                    <i class="fas {{ $pegawai->is_active ? 'fa-ban' : 'fa-check-circle' }} text-xs"></i>
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.pegawai.destroy', $pegawai) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="w-8 h-8 flex items-center justify-center bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors shadow-sm"
                                                        title="Hapus"
                                                        onclick="return confirm('Apakah Anda yakin ingin menghapus pegawai ini?')">
                                                    <i class="fas fa-trash text-xs"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-12 text-center text-gray-500 dark:text-gray-400">
                                        <div class="flex flex-col items-center justify-center">
                                            <i class="fas fa-users text-4xl mb-3 text-gray-300 dark:text-gray-600"></i>
                                            <p class="text-lg font-medium">Tidak ada data pegawai</p>
                                            <p class="text-sm mt-1">Mulai dengan menambahkan data pegawai baru.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Force Delete Warning --}}
            @if(session('warning') && session('pegawai_id'))
                <div class="bg-yellow-50 dark:bg-yellow-900/20 border-l-4 border-yellow-400 p-4 mt-6 mb-6 rounded-lg shadow animate-pulse">
                    <div class="flex items-start">
                        <i class="fas fa-exclamation-triangle text-yellow-400 text-2xl me-3 mt-0.5"></i>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-yellow-800 dark:text-yellow-200">
                                {{ session('warning') }}
                            </p>
                            <p class="text-xs text-yellow-700 dark:text-yellow-300 mt-1">
                                <strong class="text-yellow-900 dark:text-yellow-100">Peringatan:</strong> 
                                Menghapus pegawai akan menghapus semua data absensi terkait secara permanen.
                            </p>
                            <div class="flex gap-2 mt-3">
                                <form action="{{ route('admin.pegawai.force-delete', session('pegawai_id')) }}" 
                                      method="POST" 
                                      class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 text-sm font-medium flex items-center transition-colors shadow-sm"
                                            onclick="return confirm('Hapus pegawai dan semua data absensi? Tindakan ini tidak dapat dibatalkan!')">
                                        <i class="fas fa-trash me-2"></i>Hapus Paksa
                                    </button>
                                </form>
                                <a href="{{ route('admin.pegawai.index') }}" 
                                   class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400 text-sm font-medium flex items-center transition-colors">
                                    <i class="fas fa-times-circle me-2"></i>Batal
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            
            {{-- Pagination --}}
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow px-4 py-3 border-t border-gray-200 dark:border-gray-700 mt-4">
                {{ $pegawais->links() }}
            </div>
        </div>
    </div>
</x-app-layout>