<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Absensi Pegawai</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', 'Arial', sans-serif; /* Font yang support UTF-8 */
            font-size: 11px;
            line-height: 1.5;
            color: #333;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 4px solid #2c3e50;
            padding-bottom: 15px;
        }

        .header h1 {
            font-size: 20px;
            color: #2c3e50;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .header h2 {
            font-size: 16px;
            color: #3498db;
            margin-bottom: 10px;
        }

        .header p {
            font-size: 10px;
            color: #7f8c8d;
            margin: 3px 0;
        }

        .company-info {
            background: #667eea;
            color: white;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
        }

        .company-info h3 {
            font-size: 18px;
            margin-bottom: 5px;
        }

        .company-info p {
            font-size: 10px;
            opacity: 0.9;
        }

        .info-box {
            background-color: #f8f9fa;
            border-left: 4px solid #3498db;
            padding: 12px 15px;
            margin-bottom: 20px;
            border-radius: 4px;
        }

        .info-box p {
            margin: 4px 0;
            font-size: 10px;
        }

        .info-box strong {
            color: #2c3e50;
        }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 10px;
            margin: 20px 0;
        }

        .stat-card {
            background: #667eea;
            color: white;
            padding: 12px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .stat-card .number {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 5px;
            display: block;
        }

        .stat-card .label {
            font-size: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            opacity: 0.9;
        }

        .stat-card.hadir {
            background: #11998e;
        }

        .stat-card.pulang {
            background: #3498db;
        }

        .stat-card.terlambat {
            background: #ff4b2b;
        }

        .stat-card.persentase {
            background: #f5576c;
        }

        .table-container {
            width: 100%;
            overflow-x: auto;
            margin-top: 15px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
            table-layout: fixed;
        }

        thead {
            background-color: #2c3e50;
            color: white;
        }

        th {
            padding: 10px 8px;
            text-align: center;
            font-weight: bold;
            border: 1px solid #1a252f;
            text-transform: uppercase;
            font-size: 9px;
            word-wrap: break-word;
        }

        td {
            padding: 8px;
            border: 1px solid #ddd;
            text-align: center;
            word-wrap: break-word;
        }

        tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        .status-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .status-pulang {
            background-color: #10b981;
            color: white;
        }

        .status-hadir {
            background-color: #3b82f6;
            color: white;
        }

        .status-belum {
            background-color: #9ca3af;
            color: white;
        }

        .terlambat-ya {
            background-color: #ef4444;
            color: white;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: bold;
        }

        .terlambat-tidak {
            background-color: #10b981;
            color: white;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: bold;
        }

        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 3px solid #2c3e50;
            text-align: center;
            font-size: 9px;
            color: #666;
        }

        .footer p {
            margin: 5px 0;
        }

        .generated-info {
            text-align: right;
            font-size: 9px;
            color: #7f8c8d;
            margin-top: 15px;
            padding: 10px;
            background-color: #f8f9fa;
            border-radius: 4px;
        }

        @page {
            margin: 20mm;
            size: A4 landscape;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>LAPORAN ABSENSI PEGAWAI</h1>
        <h2>PT. Cahaya Abadi</h2>
        <p>Depok, Pancoran Mas, Depok City, West Java 16431, Indonesia</p>
        <p>Telp: (021) 1234-5678 | Email: Per Sempre@gmail.com</p>
    </div>

    <!-- Company Info -->
    <div class="company-info">
        <h3>SISTEM ABSENSI DIGITAL</h3>
        <p>Laporan Resmi - Dokumen Internal Perusahaan</p>
    </div>

    <!-- Info Filter -->
    <div class="info-box">
        <p><strong>Periode Laporan:</strong> 
            <?php if(request('date_from') && request('date_to')): ?>
                <?php echo e(\Carbon\Carbon::parse(request('date_from'))->translatedFormat('d F Y')); ?> 
                s/d 
                <?php echo e(\Carbon\Carbon::parse(request('date_to'))->translatedFormat('d F Y')); ?>

            <?php elseif(request('date_from')): ?>
                Mulai <?php echo e(\Carbon\Carbon::parse(request('date_from'))->translatedFormat('d F Y')); ?>

            <?php elseif(request('date_to')): ?>
                Sampai <?php echo e(\Carbon\Carbon::parse(request('date_to'))->translatedFormat('d F Y')); ?>

            <?php else: ?>
                Semua Data (Tanpa Filter)
            <?php endif; ?>
        </p>
        <p><strong>Filter Pegawai:</strong> 
            <?php if(request('pegawai_id')): ?>
                <?php
                    $filteredUser = $attendances->firstWhere('user_id', request('pegawai_id'));
                ?>
                <?php echo e($filteredUser?->user?->name ?? 'Semua Pegawai'); ?>

            <?php else: ?>
                Semua Pegawai
            <?php endif; ?>
        </p>
        <p><strong>Filter Status:</strong> 
            <?php if(request('status')): ?>
                <?php echo e(ucfirst(str_replace('_', ' ', request('status')))); ?>

            <?php else: ?>
                Semua Status
            <?php endif; ?>
        </p>
        <p><strong>Tanggal Cetak:</strong> <?php echo e(now()->format('d F Y H:i:s')); ?> WIB</p>
    </div>

    <!-- Statistics -->
    <div class="stats-container">
        <div class="stat-card">
            <span class="number"><?php echo e($stats['total_absensi'] ?? 0); ?></span>
            <span class="label">Total Absensi</span>
        </div>
        <div class="stat-card hadir">
            <span class="number"><?php echo e($stats['total_hadir'] ?? 0); ?></span>
            <span class="label">Hadir</span>
        </div>
        <div class="stat-card pulang">
            <span class="number"><?php echo e($stats['total_sudah_pulang'] ?? 0); ?></span>
            <span class="label">Sudah Pulang</span>
        </div>
        <div class="stat-card terlambat">
            <span class="number"><?php echo e($stats['total_terlambat'] ?? 0); ?></span>
            <span class="label">Terlambat</span>
        </div>
        <div class="stat-card persentase">
            <span class="number"><?php echo e($stats['persentase_hadir'] ?? 0); ?>%</span>
            <span class="label">Persentase Hadir</span>
        </div>
    </div>

    <!-- Table Title -->
    <div style="margin: 15px 0;">
        <h3 style="font-size: 14px; color: #2c3e50; margin-bottom: 10px; border-left: 4px solid #3498db; padding-left: 10px;">
            Data Absensi Pegawai
        </h3>
    </div>

    <!-- Table -->
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 12%;">Tanggal</th>
                    <th style="width: 18%;">Nama Pegawai</th>
                    <th style="width: 15%;">Email</th>
                    <th style="width: 8%;">Jam Masuk</th>
                    <th style="width: 8%;">Jam Keluar</th>
                    <th style="width: 10%;">Status</th>
                    <th style="width: 12%;">Durasi</th>
                    <th style="width: 12%;">Terlambat</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $attendances; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $attendance): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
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
                        
                        $terlambat = $checkIn && $checkIn->format('H:i') > '08:00';
                    ?>
                    <tr>
                        <td><?php echo e($index + 1); ?></td>
                        <td><?php echo e($attendance->created_at->format('d/m/Y')); ?></td>
                        <td style="text-align: left; font-weight: bold;"><?php echo e($attendance->user->name ?? 'N/A'); ?></td>
                        <td style="text-align: left; font-size: 9px;"><?php echo e($attendance->user->email ?? 'N/A'); ?></td>
                        <td><?php echo e($checkIn ? $checkIn->format('H:i') : '-'); ?></td>
                        <td><?php echo e($checkOut ? $checkOut->format('H:i') : '-'); ?></td>
                        <td>
                            <?php if($status === 'sudah_pulang'): ?>
                                <span class="status-badge status-pulang">Pulang</span>
                            <?php elseif($status === 'hadir'): ?>
                                <span class="status-badge status-hadir">Hadir</span>
                            <?php else: ?>
                                <span class="status-badge status-belum">Belum</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo e($durasi); ?></td>
                        <td>
                            <?php if($terlambat): ?>
                                <span class="terlambat-ya">Ya</span>
                            <?php else: ?>
                                <span class="terlambat-tidak">Tidak</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="9" style="text-align: center; padding: 30px; color: #e74c3c; background-color: #fef2f2; font-weight: bold;">
                            TIDAK ADA DATA ABSENSI YANG DITEMUKAN
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Summary -->
    <div style="margin-top: 25px; padding: 15px; background-color: #f8f9fa; border-radius: 8px; border-left: 4px solid #2c3e50;">
        <h4 style="font-size: 12px; color: #2c3e50; margin-bottom: 10px;">Ringkasan Laporan</h4>
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; font-size: 10px;">
            <div>
                <strong>Total Record:</strong><br><?php echo e($attendances->count()); ?>

            </div>
            <div>
                <strong>Filter Aktif:</strong><br>
                <?php
                    $filters = [];
                    if(request('date_from')) $filters[] = 'Tanggal';
                    if(request('pegawai_id')) $filters[] = 'Pegawai';
                    if(request('status')) $filters[] = 'Status';
                    echo $filters ? implode(', ', $filters) : 'Tidak Ada';
                ?>
            </div>
            <div>
                <strong>Persentase Kehadiran:</strong><br><?php echo e($stats['persentase_hadir'] ?? 0); ?>%
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>---------------------------------------------------------------</p>
        <p><strong>Dicetak oleh:</strong> <?php echo e($user->name ?? 'Admin'); ?> (<?php echo e(ucfirst($user->role ?? 'admin')); ?>)</p>
        <p><strong>Email:</strong> <?php echo e($user->email ?? '-'); ?></p>
        <p>---------------------------------------------------------------</p>
        <p>Laporan ini dihasilkan secara otomatis oleh Sistem Absensi Digital</p>
        <p>&copy; <?php echo e(date('Y')); ?> PT. Rasakan Abadi. All Rights Reserved.</p>
        <p>Halaman 1 dari 1</p>
    </div>

    <!-- Generated Info -->
    <div class="generated-info">
        <p><strong>Generated:</strong> <?php echo e(now()->format('d F Y H:i:s')); ?> WIB</p>
        <p><strong>System:</strong> Sistem Absensi Digital v1.0</p>
        <p><strong>Export Type:</strong> PDF Document (A4 Landscape)</p>
    </div>
</body>
</html><?php /**PATH C:\laragon\www\absen-pegawai\resources\views/admin/laporan/pdf.blade.php ENDPATH**/ ?>