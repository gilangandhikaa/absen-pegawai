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
            <i class="bi bi-eye me-2"></i><?php echo e(__('Detail Absensi')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-6">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
                <div class="p-6">
                    <div class="mb-6">
                        <a href="<?php echo e(route('pegawai.laporan.index')); ?>" 
                           class="inline-flex items-center text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-300">
                            <i class="bi bi-arrow-left me-2"></i>Kembali ke Laporan
                        </a>
                    </div>

                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Tanggal
                            </label>
                            <p class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                <?php echo e($attendance->created_at->isoFormat('dddd, D MMMM Y')); ?>

                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Pegawai
                            </label>
                            <p class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                <?php echo e(auth()->user()->name); ?>

                            </p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                <?php echo e(auth()->user()->email); ?>

                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Jam Masuk
                            </label>
                            <p class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                <?php echo e($attendance->check_in ? \Carbon\Carbon::parse($attendance->check_in, 'Asia/Jakarta')->format('H:i') : '-'); ?>

                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Jam Keluar
                            </label>
                            <p class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                <?php echo e($attendance->check_out ? \Carbon\Carbon::parse($attendance->check_out, 'Asia/Jakarta')->format('H:i') : '-'); ?>

                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Status
                            </label>
                            <?php if($attendance->check_out): ?>
                                <span class="px-3 py-1 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 rounded">
                                    <i class="bi bi-check-circle me-1"></i>Sudah Pulang
                                </span>
                            <?php elseif($attendance->check_in): ?>
                                <span class="px-3 py-1 bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 rounded">
                                    <i class="bi bi-play-circle me-1"></i>Hadir
                                </span>
                            <?php else: ?>
                                <span class="px-3 py-1 bg-gray-200 dark:bg-gray-600 text-gray-700 dark:text-gray-300 rounded">
                                    <i class="bi bi-x-circle me-1"></i>Tidak Hadir
                                </span>
                            <?php endif; ?>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Terlambat
                            </label>
                            <?php if($attendance->is_late): ?>
                                <span class="px-3 py-1 bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400 rounded">
                                    <i class="bi bi-exclamation-triangle me-1"></i>Ya
                                </span>
                            <?php else: ?>
                                <span class="px-3 py-1 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 rounded">
                                    <i class="bi bi-check-circle me-1"></i>Tidak
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php if($attendance->check_in && $attendance->check_out): ?>
                        <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Durasi Kerja
                            </label>
                            <?php
                                $checkIn = \Carbon\Carbon::parse($attendance->check_in, 'Asia/Jakarta');
                                $checkOut = \Carbon\Carbon::parse($attendance->check_out, 'Asia/Jakarta');
                                $durationHours = $checkIn->diffInHours($checkOut);
                                $durationMinutes = $checkIn->diffInMinutes($checkOut) % 60;
                            ?>
                            <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                                <?php echo e($durationHours); ?> jam <?php echo e($durationMinutes); ?> menit
                            </p>
                        </div>
                    <?php endif; ?>

                    <?php if($attendance->notes): ?>
                        <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Keterangan
                            </label>
                            <p class="text-gray-900 dark:text-gray-100"><?php echo e($attendance->notes); ?></p>
                        </div>
                    <?php endif; ?>

                    <div class="mt-8 pt-6 border-t border-gray-200 dark:border-gray-700 flex justify-end">
                        <a href="<?php echo e(route('pegawai.laporan.index')); ?>" 
                           class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500">
                            Tutup
                        </a>
                    </div>
                </div>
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
<?php endif; ?><?php /**PATH C:\laragon\www\absen-pegawai\resources\views/pegawai/laporan/show.blade.php ENDPATH**/ ?>