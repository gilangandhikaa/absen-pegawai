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
            <i class="bi bi-person-circle me-2"></i><?php echo e(__('Profil Saya')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                
                
                <div class="lg:col-span-1">
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
                        <div class="bg-gradient-to-r from-indigo-600 to-purple-700 p-6 text-center">
                            <div class="relative inline-block">
                                <?php if($user->profile_picture): ?>
                                    <img src="<?php echo e(Storage::url($user->profile_picture)); ?>" 
                                         alt="<?php echo e($user->name); ?>"
                                         class="w-32 h-32 rounded-full border-4 border-white object-cover">
                                <?php else: ?>
                                    <div class="w-32 h-32 rounded-full bg-white/20 flex items-center justify-center text-white text-4xl font-bold">
                                        <?php echo e(strtoupper(substr($user->name, 0, 1))); ?>

                                    </div>
                                <?php endif; ?>
                                <a href="<?php echo e(route('pegawai.profil.edit')); ?>" 
                                   class="absolute bottom-0 right-0 bg-white dark:bg-gray-800 rounded-full p-2 shadow-lg hover:shadow-xl transition">
                                    <i class="bi bi-pencil-fill text-indigo-600 dark:text-indigo-400"></i>
                                </a>
                            </div>
                            <h3 class="text-xl font-bold text-white mt-4"><?php echo e($user->name); ?></h3>
                            <p class="text-white/80 text-sm"><?php echo e($user->email); ?></p>
                            <span class="inline-block mt-2 px-3 py-1 bg-white/20 rounded-full text-xs text-white">
                                <?php echo e(ucfirst($user->role)); ?>

                            </span>
                        </div>

                        <div class="p-4 border-t border-gray-200 dark:border-gray-700">
                            <div class="space-y-3">
                                <div class="flex items-center gap-3">
                                    <i class="bi bi-envelope text-indigo-600 dark:text-indigo-400"></i>
                                    <span class="text-sm text-gray-700 dark:text-gray-300"><?php echo e($user->email); ?></span>
                                </div>
                                <?php if($user->phone): ?>
                                    <div class="flex items-center gap-3">
                                        <i class="bi bi-telephone text-indigo-600 dark:text-indigo-400"></i>
                                        <span class="text-sm text-gray-700 dark:text-gray-300"><?php echo e($user->phone); ?></span>
                                    </div>
                                <?php endif; ?>
                                <?php if($user->address): ?>
                                    <div class="flex items-start gap-3">
                                        <i class="bi bi-geo-alt text-indigo-600 dark:text-indigo-400 mt-1"></i>
                                        <span class="text-sm text-gray-700 dark:text-gray-300"><?php echo e($user->address); ?></span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="p-4 bg-gray-50 dark:bg-gray-700/50 border-t border-gray-200 dark:border-gray-700">
                            <div class="flex items-center justify-between">
                                <span class="text-xs text-gray-600 dark:text-gray-400">Member sejak</span>
                                <span class="text-sm font-semibold text-gray-900 dark:text-gray-100">
                                    <?php echo e($accountInfo['member_since']); ?>

                                </span>
                            </div>
                            <div class="flex items-center justify-between mt-2">
                                <span class="text-xs text-gray-600 dark:text-gray-400">Status Akun</span>
                                <span class="text-sm font-semibold">
                                    <?php if($accountInfo['account_status'] === 'Aktif'): ?>
                                        <span class="text-green-600 dark:text-green-400">
                                            <i class="bi bi-check-circle me-1"></i><?php echo e($accountInfo['account_status']); ?>

                                        </span>
                                    <?php else: ?>
                                        <span class="text-red-600 dark:text-red-400">
                                            <i class="bi bi-x-circle me-1"></i><?php echo e($accountInfo['account_status']); ?>

                                        </span>
                                    <?php endif; ?>
                                </span>
                            </div>
                        </div>
                    </div>

                    
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow mt-6">
                        <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                            <h4 class="font-semibold text-gray-900 dark:text-gray-100">Aksi Cepat</h4>
                        </div>
                        <div class="divide-y divide-gray-200 dark:divide-gray-700">
                            <a href="<?php echo e(route('pegawai.profil.edit')); ?>" 
                               class="flex items-center gap-3 p-4 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                <i class="bi bi-pencil-square text-indigo-600 dark:text-indigo-400"></i>
                                <span class="text-sm text-gray-700 dark:text-gray-300">Edit Profil</span>
                            </a>
                            <a href="<?php echo e(route('pegawai.profil.password.edit')); ?>" 
                               class="flex items-center gap-3 p-4 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                <i class="bi bi-key text-orange-600 dark:text-orange-400"></i>
                                <span class="text-sm text-gray-700 dark:text-gray-300">Ubah Password</span>
                            </a>
                            <a href="<?php echo e(route('pegawai.profil.settings')); ?>" 
                               class="flex items-center gap-3 p-4 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                <i class="bi bi-gear text-purple-600 dark:text-purple-400"></i>
                                <span class="text-sm text-gray-700 dark:text-gray-300">Pengaturan</span>
                            </a>
                            <a href="<?php echo e(route('pegawai.profil.activity-log')); ?>" 
                               class="flex items-center gap-3 p-4 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                <i class="bi bi-clock-history text-blue-600 dark:text-blue-400"></i>
                                <span class="text-sm text-gray-700 dark:text-gray-300">Riwayat Aktivitas</span>
                            </a>
                            <a href="<?php echo e(route('pegawai.profil.export-data')); ?>" 
                               class="flex items-center gap-3 p-4 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                <i class="bi bi-download text-green-600 dark:text-green-400"></i>
                                <span class="text-sm text-gray-700 dark:text-gray-300">Export Data</span>
                            </a>
                        </div>
                    </div>
                </div>

                
                <div class="lg:col-span-2 space-y-6">
                    
                    
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow">
                        <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                            <h3 class="font-semibold text-gray-900 dark:text-gray-100">
                                <i class="bi bi-bar-chart me-2"></i>Statistik Absensi
                            </h3>
                        </div>
                        <div class="p-4 grid grid-cols-2 md:grid-cols-4 gap-4">
                            <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-4 text-center">
                                <p class="text-sm text-blue-700 dark:text-blue-300 mb-1">Total Absen</p>
                                <p class="text-2xl font-bold text-blue-900 dark:text-blue-100"><?php echo e($attendanceStats['total_absen']); ?></p>
                            </div>
                            <div class="bg-green-50 dark:bg-green-900/20 rounded-lg p-4 text-center">
                                <p class="text-sm text-green-700 dark:text-green-300 mb-1">Hadir</p>
                                <p class="text-2xl font-bold text-green-900 dark:text-green-100"><?php echo e($attendanceStats['hadir']); ?></p>
                            </div>
                            <div class="bg-purple-50 dark:bg-purple-900/20 rounded-lg p-4 text-center">
                                <p class="text-sm text-purple-700 dark:text-purple-300 mb-1">Sudah Pulang</p>
                                <p class="text-2xl font-bold text-purple-900 dark:text-purple-100"><?php echo e($attendanceStats['sudah_pulang']); ?></p>
                            </div>
                            <div class="bg-orange-50 dark:bg-orange-900/20 rounded-lg p-4 text-center">
                                <p class="text-sm text-orange-700 dark:text-orange-300 mb-1">Terlambat</p>
                                <p class="text-2xl font-bold text-orange-900 dark:text-orange-100"><?php echo e($attendanceStats['terlambat']); ?></p>
                            </div>
                        </div>
                        <div class="px-4 pb-4">
                            <div class="mt-4">
                                <div class="flex items-center justify-between mb-1">
                                    <span class="text-sm text-gray-600 dark:text-gray-400">Persentase Kehadiran</span>
                                    <span class="text-sm font-semibold text-gray-900 dark:text-gray-100"><?php echo e($attendanceStats['percentage']); ?>%</span>
                                </div>
                                <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                    <div class="bg-indigo-600 h-2 rounded-full" style="width: <?php echo e($attendanceStats['percentage']); ?>%"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow">
                        <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                            <h3 class="font-semibold text-gray-900 dark:text-gray-100">
                                <i class="bi bi-clock-history me-2"></i>Aktivitas Terakhir
                            </h3>
                        </div>
                        <div class="divide-y divide-gray-200 dark:divide-gray-700">
                            <?php $__empty_1 = true; $__currentLoopData = $recentActivities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <div class="p-4 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                    <div class="flex items-start gap-3">
                                        <div class="w-10 h-10 rounded-full bg-indigo-100 dark:bg-indigo-900/30 flex items-center justify-center flex-shrink-0">
                                            <?php if($activity['type'] === 'absen'): ?>
                                                <i class="bi bi-calendar-check text-indigo-600 dark:text-indigo-400"></i>
                                            <?php else: ?>
                                                <i class="bi bi-person text-indigo-600 dark:text-indigo-400"></i>
                                            <?php endif; ?>
                                        </div>
                                        <div class="flex-1">
                                            <p class="font-medium text-gray-900 dark:text-gray-100"><?php echo e($activity['action']); ?></p>
                                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                                <?php echo e($activity['time']->diffForHumans()); ?>

                                            </p>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <div class="p-8 text-center text-gray-500 dark:text-gray-400">
                                    <i class="bi bi-inbox text-3xl mb-2"></i>
                                    <p>Belum ada aktivitas</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow">
                        <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                            <h3 class="font-semibold text-gray-900 dark:text-gray-100">
                                <i class="bi bi-info-circle me-2"></i>Informasi Akun
                            </h3>
                        </div>
                        <div class="p-4 space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600 dark:text-gray-400">Terdaftar sejak</span>
                                <span class="text-sm font-medium text-gray-900 dark:text-gray-100"><?php echo e($accountInfo['member_since']); ?></span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600 dark:text-gray-400">Login terakhir</span>
                                <span class="text-sm font-medium text-gray-900 dark:text-gray-100"><?php echo e($accountInfo['last_login']); ?></span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600 dark:text-gray-400">Status akun</span>
                                <span class="text-sm font-medium">
                                    <?php if($accountInfo['account_status'] === 'Aktif'): ?>
                                        <span class="text-green-600 dark:text-green-400">
                                            <i class="bi bi-check-circle-fill me-1"></i><?php echo e($accountInfo['account_status']); ?>

                                        </span>
                                    <?php else: ?>
                                        <span class="text-red-600 dark:text-red-400">
                                            <i class="bi bi-x-circle-fill me-1"></i><?php echo e($accountInfo['account_status']); ?>

                                        </span>
                                    <?php endif; ?>
                                </span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600 dark:text-gray-400">Role</span>
                                <span class="text-sm font-medium text-indigo-600 dark:text-indigo-400"><?php echo e($accountInfo['role']); ?></span>
                            </div>
                        </div>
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
<?php endif; ?><?php /**PATH C:\laragon\www\absen-pegawai\resources\views/pegawai/profil/index.blade.php ENDPATH**/ ?>