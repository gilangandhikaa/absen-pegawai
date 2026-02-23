<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Absensi - {{ auth()->user()->name }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #333;
            padding-bottom: 20px;
        }
        .header h1 {
            font-size: 24px;
            margin: 0;
            font-weight: bold;
        }
        .header p {
            margin: 5px 0;
            font-size: 14px;
        }
        .info-box {
            background-color: #f5f5f5;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .info-box p {
            margin: 5px 0;
            font-size: 13px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #333;
        }
        th {
            background-color: #333;
            color: white;
            padding: 10px;
            text-align: left;
            font-size: 12px;
            font-weight: bold;
        }
        td {
            padding: 8px;
            font-size: 11px;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 12px;
            color: #666;
        }
        .status-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
        }
        .status-hadir {
            background-color: #d1fae5;
            color: #065f46;
        }
        .status-pulang {
            background-color: #dcfce7;
            color: #166534;
        }
        .status-belum {
            background-color: #e5e7eb;
            color: #4b5563;
        }
        .terlambat-badge {
            background-color: #fee2e2;
            color: #b91c1c;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN ABSENSI</h1>
        <p>PT. Contoh Perusahaan</p>
        <p>{{ now()->isoFormat('dddd, D MMMM Y') }}</p>
    </div>

    <div class="info-box">
        <p><strong>Nama Pegawai:</strong> {{ auth()->user()->name }}</p>
        <p><strong>NIP:</strong> {{ auth()->user()->nip ?? '-' }}</p>
        <p><strong>Departemen:</strong> {{ auth()->user()->department ?? '-' }}</p>
        <p><strong>Periode:</strong> {{ request('date_from') ?? now()->startOfMonth()->format('d/m/Y') }} - {{ request('date_to') ?? now()->endOfMonth()->format('d/m/Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Jam Masuk</th>
                <th>Jam Keluar</th>
                <th>Status</th>
                <th>Terlambat</th>
                <th>Durasi Kerja</th>
            </tr>
        </thead>
        <tbody>
            @forelse($attendances as $attendance)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $attendance->created_at->format('d/m/Y') }}</td>
                    <td>{{ $attendance->check_in ? \Carbon\Carbon::parse($attendance->check_in, 'Asia/Jakarta')->format('H:i') : '-' }}</td>
                    <td>{{ $attendance->check_out ? \Carbon\Carbon::parse($attendance->check_out, 'Asia/Jakarta')->format('H:i') : '-' }}</td>
                    <td>
                        @if($attendance->check_out)
                            <span class="status-badge status-pulang">Sudah Pulang</span>
                        @elseif($attendance->check_in)
                            <span class="status-badge status-hadir">Hadir</span>
                        @else
                            <span class="status-badge status-belum">Tidak Hadir</span>
                        @endif
                    </td>
                    <td>
                        @if($attendance->is_late)
                            <span class="terlambat-badge">Ya</span>
                        @else
                            -
                        @endif
                    </td>
                    <td>
                        @if($attendance->check_in && $attendance->check_out)
                            @php
                                $checkIn = \Carbon\Carbon::parse($attendance->check_in, 'Asia/Jakarta');
                                $checkOut = \Carbon\Carbon::parse($attendance->check_out, 'Asia/Jakarta');
                                $durationHours = $checkIn->diffInHours($checkOut);
                                $durationMinutes = $checkIn->diffInMinutes($checkOut) % 60;
                            @endphp
                            {{ $durationHours }}j {{ $durationMinutes }}m
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 20px;">
                        Tidak ada data absensi
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Laporan ini dicetak secara otomatis oleh sistem absensi</p>
        <p>Halaman 1 dari 1</p>
    </div>
</body>
</html>