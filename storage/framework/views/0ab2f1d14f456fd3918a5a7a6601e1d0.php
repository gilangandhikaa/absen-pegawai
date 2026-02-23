<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Data Absensi Pegawai</title>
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
        .header h2 {
            font-size: 18px;
            margin: 5px 0;
            color: #555;
        }
        .header p {
            margin: 3px 0;
            font-size: 14px;
        }
        .info-box {
            background-color: #f5f5f5;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #333;
        }
        .info-box p {
            margin: 5px 0;
            font-size: 13px;
        }
        .stats-box {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        .stat-card {
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 10px;
            margin: 5px;
            min-width: 120px;
            text-align: center;
        }
        .stat-card strong {
            display: block;
            font-size: 18px;
            color: #333;
            margin-bottom: 5px;
        }
        .stat-card span {
            font-size: 12px;
            color: #666;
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
            margin-top: 40px;
            text-align: center;
            font-size: 12px;
            color: #666;
            border-top: 2px solid #333;
            padding-top: 15px;
        }
        .status-badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
        }
        .status-pulang {
            background-color: #dcfce7;
            color: #166534;
        }
        .status-hadir {
            background-color: #dbeafe;
            color: #1e40af;
        }
        .status-belum {
            background-color: #e5e7eb;
            color: #4b5563;
        }
        .terlambat-ya {
            background-color: #fee2e2;
            color: #b91c1c;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 10px;
        }
        .terlambat-tidak {
            background-color: #d1fae5;
            color: #065f46;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 10px;
        }
        .page-break {
            page-break-after: always;
        }
        @page {
            margin: 20mm;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN DATA ABSENSI PEGAWAI</h1>
        <h2>PT. Rasakan Abadi</h2>
        <p><?php echo e(now()->translatedFormat('l, d F Y')); ?></p>
        <p>Jam Cetak: <?php echo e(now()->setTimezone('Asia/Jakarta')->format('H:i:s')); ?></p>
    </div>

    <div class="info-box">
        <p><strong>Periode Laporan:</strong> 
            <?php if(request('date')): ?>
                <?php echo e(\Carbon\Carbon::parse(request('date'))->translatedFormat('l, d F Y')); ?>

            <?php else: ?>
                Semua Data
            <?php endif; ?>
        </p>
        <p><strong>Filter Pegawai:</strong> 
            <?php if(request('user_id')): ?>
                <?php
                    $filteredUser = $attendances->firstWhere('user_id', request('user_id'));
                ?>
                <?php echo e($filteredUser?->user?->name ?? 'Semua Pegawai'); ?>

            <?php else: ?>
                Semua Pegawai
            <?php endif; ?>
        </p>
    </div>

    <div class="stats-box">
        <div class="stat-card">
            <strong><?php echo e($stats['total'] ?? 0); ?></strong>
            <span>Total Data</span>
        </div>
        <div class="stat-card">
            <strong><?php echo e($stats['hadir'] ?? 0); ?></strong>
            <span>Hadir</span>
        </div>
        <div class="stat-card">
            <strong><?php echo e($stats['sudah_pulang'] ?? 0); ?></strong>
            <span>Sudah Pulang</span>
        </div>
        <div class="stat-card">
            <strong><?php echo e($stats['terlambat'] ?? 0); ?></strong>
            <span>Terlambat</span>
        </div>
        <div class="stat-card">
            <strong><?php echo e($stats['belum_absen'] ?? 0); ?></strong>
            <span>Belum Absen</span>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama Pegawai</th>
                <th>Email</th>
                <th>Jam Masuk</th>
                <th>Jam Keluar</th>
                <th>Status</th>
                <th>Durasi Kerja</th>
                <th>Terlambat</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $attendances; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attendance): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $checkIn = $attendance->check_in ? \Carbon\Carbon::parse($attendance->check_in, 'Asia/Jakarta') : null;
                    $checkOut = $attendance->check_out ? \Carbon\Carbon::parse($attendance->check_out, 'Asia/Jakarta') : null;
                    
                    $status = $checkOut ? 'sudah_pulang' : ($checkIn ? 'hadir' : 'belum_absen');
                    
                    $durasi = '-';
                    if ($checkIn && $checkOut) {
                        $hours = $checkIn->diffInHours($checkOut);
                        $minutes = $checkIn->diffInMinutes($checkOut) % 60;
                        $durasi = "{$hours}j {$minutes}m";
                    }
                ?>
                <tr>
                    <td><?php echo e($loop->iteration); ?></td>
                    <td><?php echo e($attendance->created_at->format('d/m/Y')); ?></td>
                    <td><?php echo e($attendance->user->name ?? 'N/A'); ?></td>
                    <td><?php echo e($attendance->user->email ?? 'N/A'); ?></td>
                    <td><?php echo e($checkIn ? $checkIn->format('H:i') : '-'); ?></td>
                    <td><?php echo e($checkOut ? $checkOut->format('H:i') : '-'); ?></td>
                    <td>
                        <?php if($status === 'sudah_pulang'): ?>
                            <span class="status-badge status-pulang">Sudah Pulang</span>
                        <?php elseif($status === 'hadir'): ?>
                            <span class="status-badge status-hadir">Hadir</span>
                        <?php else: ?>
                            <span class="status-badge status-belum">Belum Absen</span>
                        <?php endif; ?>
                    </td>
                    <td><?php echo e($durasi); ?></td>
                    <td>
                        <?php if($attendance->is_late): ?>
                            <span class="terlambat-ya">Ya</span>
                        <?php else: ?>
                            <span class="terlambat-tidak">Tidak</span>
                        <?php endif; ?>
                    </td>
                    <td><?php echo e($attendance->notes ?? '-'); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="10" style="text-align: center; padding: 20px; color: #e74c3c; background-color: #fef2f2;">
                        <strong>⚠️ Tidak ada data absensi yang ditemukan</strong>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="footer">
        <p><strong>Dicetak oleh:</strong> <?php echo e($user->name ?? 'Admin'); ?> (<?php echo e($user->role ?? 'admin'); ?>)</p>
        <p>Laporan ini dihasilkan secara otomatis oleh Sistem Absensi Pegawai</p>
        <p>© <?php echo e(date('Y')); ?> PT. Contoh Perusahaan. All Rights Reserved.</p>
    </div>
</body>
</html><?php /**PATH C:\laragon\www\absen-pegawai\resources\views/admin/absensi/pdf.blade.php ENDPATH**/ ?>