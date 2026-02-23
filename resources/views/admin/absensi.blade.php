@extends('layouts.app')

@section('content')
<div class="container mx-auto py-6">
    <h1 class="text-2xl font-bold mb-4">Data Absensi Pegawai</h1>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 text-red-800 p-2 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    <table class="min-w-full border border-gray-200 rounded">
        <thead class="bg-gray-100">
            <tr>
                <th class="px-4 py-2 border">#</th>
                <th class="px-4 py-2 border">Nama Pegawai</th>
                <th class="px-4 py-2 border">Tanggal</th>
                <th class="px-4 py-2 border">Jam Masuk</th>
                <th class="px-4 py-2 border">Jam Keluar</th>
                <th class="px-4 py-2 border">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($attendances as $key => $att)
            <tr>
                <td class="px-4 py-2 border">{{ $key + 1 }}</td>
                <td class="px-4 py-2 border">{{ $att->user->name }}</td>
                <td class="px-4 py-2 border">{{ $att->tanggal }}</td>
                <td class="px-4 py-2 border">{{ $att->jam_masuk }}</td>
                <td class="px-4 py-2 border">{{ $att->jam_keluar ?? '-' }}</td>
                <td class="px-4 py-2 border flex gap-2">
                    <a href="{{ route('admin.absensi.edit', $att->id) }}"
                        class="bg-yellow-200 text-yellow-800 px-2 py-1 rounded">Edit</a>

                    <form action="{{ route('admin.absensi.destroy', $att->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-200 text-red-800 px-2 py-1 rounded">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-4 py-2 text-center border">Belum ada absensi</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
