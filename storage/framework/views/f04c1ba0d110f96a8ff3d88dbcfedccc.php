<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            <i class="fas fa-calendar-check me-2"></i><?php echo e(__('Data Absensi Pegawai')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow mb-6">
                <div class="p-4">
                    <form action="<?php echo e(route('admin.absensi.index')); ?>" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Tanggal
                            </label>
                            <input type="date" name="date" value="<?php echo e(request('date')); ?>" 
                                   class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:text-white">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Pegawai
                            </label>
                            <select name="user_id" 
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:text-white">
                                <option value="">Semua Pegawai</option>
                                <?php $__currentLoopData = $pegawais; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pegawai): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($pegawai->id); ?>" 
                                            <?php echo e(request('user_id') == $pegawai->id ? 'selected' : ''); ?>>
                                        <?php echo e($pegawai->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Status
                            </label>
                            <select name="status" 
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:text-white">
                                <option value="">Semua Status</option>
                                <option value="hadir" <?php echo e(request('status') == 'hadir' ? 'selected' : ''); ?>>
                                    Hadir
                                </option>
                                <option value="sudah_pulang" <?php echo e(request('status') == 'sudah_pulang' ? 'selected' : ''); ?>>
                                    Sudah Pulang
                                </option>
                                <option value="belum_absen" <?php echo e(request('status') == 'belum_absen' ? 'selected' : ''); ?>>
                                    Belum Absen
                                </option>
                            </select>
                        </div>
                        <div class="flex items-end">
                            <button type="submit" 
                                    class="w-full px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-colors">
                                <i class="fas fa-search me-2"></i>Filter
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 border-l-4 border-blue-500 stat-card">
                    <p class="text-sm text-gray-600 dark:text-gray-400">Total Data</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-gray-100"><?php echo e($stats['total']); ?></p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 border-l-4 border-green-500 stat-card">
                    <p class="text-sm text-gray-600 dark:text-gray-400">Hadir</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-gray-100"><?php echo e($stats['hadir']); ?></p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 border-l-4 border-purple-500 stat-card">
                    <p class="text-sm text-gray-600 dark:text-gray-400">Sudah Pulang</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-gray-100"><?php echo e($stats['sudah_pulang']); ?></p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 border-l-4 border-orange-500 stat-card">
                    <p class="text-sm text-gray-600 dark:text-gray-400">Terlambat</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-gray-100"><?php echo e($stats['terlambat']); ?></p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 border-l-4 border-red-500 stat-card">
                    <p class="text-sm text-gray-600 dark:text-gray-400">Belum Absen</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-gray-100"><?php echo e($stats['belum_absen']); ?></p>
                </div>
            </div>

            
            <div class="mb-6 flex flex-col md:flex-row justify-between items-center gap-4">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                    <i class="fas fa-list me-2"></i>Daftar Absensi
                </h3>
                <div class="flex flex-wrap gap-2">
                    <a href="<?php echo e(route('admin.absensi.rekap-pegawai')); ?>" 
                       class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 transition-colors flex items-center">
                        <i class="fas fa-file-alt me-2"></i>Rekap Pegawai
                    </a>
                    <a href="<?php echo e(route('admin.absensi.export.excel', request()->all())); ?>" 
                       class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors flex items-center">
                        <i class="fas fa-file-excel me-2"></i>Export Excel
                    </a>
                    <a href="<?php echo e(route('admin.absensi.export.pdf', request()->all())); ?>" 
                       class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 transition-colors flex items-center">
                        <i class="fas fa-file-pdf me-2"></i>Export PDF
                    </a>
                </div>
            </div>

            
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Tanggal</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Pegawai</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Jam Masuk</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Jam Keluar</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Status</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            <?php $__empty_1 = true; $__currentLoopData = $attendances; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attendance): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr class="table-row hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                                        <?php echo e($attendance->created_at->isoFormat('dddd, D MMMM Y')); ?>

                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                                        <div class="font-medium"><?php echo e($attendance->user->name ?? 'N/A'); ?></div>
                                        <small class="text-gray-500 dark:text-gray-400"><?php echo e($attendance->user->email ?? 'N/A'); ?></small>
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                                        <?php echo e($attendance->check_in ? \Carbon\Carbon::parse($attendance->check_in, 'Asia/Jakarta')->format('H:i') : '-'); ?>

                                        <?php if($attendance->is_late): ?>
                                            <span class="text-red-500 text-xs ml-1">
                                                <i class="fas fa-exclamation-triangle"></i> Terlambat
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                                        <?php echo e($attendance->check_out ? \Carbon\Carbon::parse($attendance->check_out, 'Asia/Jakarta')->format('H:i') : '-'); ?>

                                    </td>
                                    <td class="px-4 py-3 text-sm">
                                        <?php if($attendance->check_out): ?>
                                            <span class="px-2 py-1 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 rounded-full text-xs font-semibold flex items-center w-fit gap-1">
                                                <i class="fas fa-check-circle"></i> Sudah Pulang
                                            </span>
                                        <?php elseif($attendance->check_in): ?>
                                            <span class="px-2 py-1 bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 rounded-full text-xs font-semibold flex items-center w-fit gap-1">
                                                <i class="fas fa-clock"></i> Belum Pulang
                                            </span>
                                        <?php else: ?>
                                            <span class="px-2 py-1 bg-gray-200 dark:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-full text-xs font-semibold flex items-center w-fit gap-1">
                                                <i class="fas fa-times-circle"></i> Belum Absen
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-4 py-3 text-sm">
                                        <div class="flex space-x-2">
                                            <a href="<?php echo e(route('admin.absensi.show', $attendance)); ?>" 
                                               class="w-8 h-8 flex items-center justify-center bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-colors"
                                               title="Detail">
                                                <i class="fas fa-eye text-xs"></i>
                                            </a>
                                            <a href="<?php echo e(route('admin.absensi.edit', $attendance)); ?>" 
                                               class="w-8 h-8 flex items-center justify-center bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-yellow-500 transition-colors"
                                               title="Edit">
                                                <i class="fas fa-pencil-alt text-xs"></i>
                                            </a>
                                            <form action="<?php echo e(route('admin.absensi.destroy', $attendance)); ?>" method="POST" 
                                                  onsubmit="return confirm('Yakin ingin menghapus data ini?')" class="inline">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit" 
                                                        class="w-8 h-8 flex items-center justify-center bg-red-600 text-white rounded-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 transition-colors"
                                                        title="Hapus">
                                                    <i class="fas fa-trash text-xs"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="6" class="px-4 py-12 text-center text-gray-500 dark:text-gray-400">
                                        <div class="flex flex-col items-center justify-center">
                                            <i class="fas fa-inbox text-4xl mb-3 text-gray-300 dark:text-gray-600"></i>
                                            <p class="text-lg font-medium">Belum ada data absensi</p>
                                            <p class="text-sm mt-1">Coba ubah filter pencarian Anda.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                
                <?php if($attendances->hasPages()): ?>
                    <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700">
                        <?php echo e($attendances->links()); ?>

                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?><?php /**PATH C:\laragon\www\absen-pegawai\resources\views/admin/absensi/index.blade.php ENDPATH**/ ?>