<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pegawai - <?php echo e(now()->format('d/m/Y')); ?></title>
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
        .status-aktif {
            background-color: #dcfce7;
            color: #166534;
        }
        .status-nonaktif {
            background-color: #fee2e2;
            color: #b91c1c;
        }
        @page {
            margin: 40px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>DATA PEGAWAI</h1>
        <h2>PT. Cahaya Abadi</h2>
        <p><?php echo e(now()->locale('id')->isoFormat('dddd, D MMMM Y')); ?></p>
        <p>Jam Cetak: <?php echo e(now()->setTimezone('Asia/Jakarta')->format('H:i:s')); ?></p>
    </div>

    <div class="info-box">
        <p><strong>Total Pegawai:</strong> <?php echo e($pegawais->count()); ?> orang</p>
        <p><strong>Tanggal Export:</strong> <?php echo e(now()->locale('id')->isoFormat('D MMMM Y')); ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Telepon</th>
                <th>Alamat</th>
                <th>Status</th>
                <th>Tanggal Daftar</th>
                <th>Terakhir Update</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $pegawais; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pegawai): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($loop->iteration); ?></td>
                    <td><?php echo e($pegawai->name); ?></td>
                    <td><?php echo e($pegawai->email); ?></td>
                    <td><?php echo e($pegawai->phone ?? '-'); ?></td>
                    <td><?php echo e($pegawai->address ?? '-'); ?></td>
                    <td>
                        <?php if($pegawai->is_active): ?>
                            <span class="status-badge status-aktif">Aktif</span>
                        <?php else: ?>
                            <span class="status-badge status-nonaktif">Nonaktif</span>
                        <?php endif; ?>
                    </td>
                    <td><?php echo e($pegawai->created_at->format('d/m/Y H:i')); ?></td>
                    <td><?php echo e($pegawai->updated_at->format('d/m/Y H:i')); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="8" style="text-align: center; padding: 20px;">
                        Tidak ada data pegawai
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="footer">
        <p><strong>Dicetak oleh:</strong> <?php echo e($user->name ?? 'Admin'); ?> (<?php echo e($user->role ?? 'admin'); ?>)</p>
        <p>Laporan ini dihasilkan secara otomatis oleh Sistem Absensi Pegawai</p>
        <p>Halaman 1 dari 1</p>
    </div>
</body>
</html><?php /**PATH C:\laragon\www\absen-pegawai\resources\views/admin/pegawai/pdf.blade.php ENDPATH**/ ?>