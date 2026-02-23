<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Dashboard Pegawai']); ?>
    <div class="min-h-screen bg-gray-50 dark:bg-gray-900 transition-colors duration-300">
        <div class="container mx-auto px-4 py-6 max-w-7xl">
            <!-- Header with Dark Mode Toggle -->
            <div class="mb-6">
                <div class="flex justify-between items-center flex-wrap gap-4">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-1">
                            <i class="fas fa-hand-wave text-blue-600 mr-2"></i>Selamat Datang, <?php echo e(explode(' ', $user->name)[0]); ?>!
                        </h2>
                        <p class="text-gray-600 dark:text-gray-400">Dashboard Absensi Pegawai</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="px-4 py-2 rounded-full text-sm font-medium <?php echo e($user->is_active ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200'); ?>">
                            <i class="fas fa-circle mr-1 text-xs"></i><?php echo e($user->status_label); ?>

                        </span>
                        <button id="themeToggle" class="w-12 h-12 rounded-full border-2 border-blue-600 dark:border-blue-400 text-blue-600 dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-gray-800 transition-all duration-300 flex items-center justify-center">
                            <i class="fas fa-moon dark:hidden"></i>
                            <i class="fas fa-sun hidden dark:block"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <!-- Total Absen -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 dark:text-gray-400 text-sm font-bold uppercase mb-1">Total Absen</p>
                            <h3 class="text-3xl font-bold text-blue-600 dark:text-blue-400"><?php echo e($stats['total'] ?? 0); ?></h3>
                        </div>
                        <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-700 rounded-2xl flex items-center justify-center text-white text-2xl shadow-lg hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-clipboard-list"></i>
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-1">
                            <div class="bg-blue-600 dark:bg-blue-400 h-1 rounded-full transition-all duration-500" style="width: <?php echo e($stats['percentage'] ?? 0); ?>%"></div>
                        </div>
                    </div>
                </div>

                <!-- Hadir -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 dark:text-gray-400 text-sm font-bold uppercase mb-1">Hadir</p>
                            <h3 class="text-3xl font-bold text-green-600 dark:text-green-400"><?php echo e($stats['hadir'] ?? 0); ?></h3>
                        </div>
                        <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-700 rounded-2xl flex items-center justify-center text-white text-2xl shadow-lg hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-1">
                            <div class="bg-green-600 dark:bg-green-400 h-1 rounded-full transition-all duration-500" style="width: <?php echo e($stats['hadir'] > 0 && $stats['total'] > 0 ? ($stats['hadir'] / $stats['total'] * 100) : 0); ?>%"></div>
                        </div>
                    </div>
                </div>

                <!-- Tingkat Kehadiran -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 dark:text-gray-400 text-sm font-bold uppercase mb-1">Tingkat Kehadiran</p>
                            <h3 class="text-3xl font-bold text-cyan-600 dark:text-cyan-400"><?php echo e(number_format($stats['percentage'] ?? 0, 1)); ?>%</h3>
                        </div>
                        <div class="w-16 h-16 bg-gradient-to-br from-cyan-500 to-cyan-700 rounded-2xl flex items-center justify-center text-white text-2xl shadow-lg hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-chart-line"></i>
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-1">
                            <div class="bg-cyan-600 dark:bg-cyan-400 h-1 rounded-full transition-all duration-500" style="width: <?php echo e($stats['percentage'] ?? 0); ?>%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Profile Card -->
                <div class="lg:col-span-1">
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 h-full">
                        <div class="text-center">
                            <div class="mb-5 relative inline-block">
                                <div class="absolute inset-0 bg-blue-500 rounded-full animate-ping opacity-20"></div>
                                <div class="relative">
                                    <img src="<?php echo e($user->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=0D6EFD&color=fff'); ?>" 
                                         alt="<?php echo e($user->name); ?>" 
                                         class="w-28 h-28 rounded-full border-4 border-blue-500 dark:border-blue-400 object-cover shadow-lg">
                                    <span class="absolute bottom-1 right-1 w-5 h-5 bg-green-500 border-4 border-white dark:border-gray-800 rounded-full"></span>
                                </div>
                            </div>
                            
                            <h4 class="text-xl font-bold text-gray-800 dark:text-white mb-2"><?php echo e($user->name); ?></h4>
                            <p class="text-gray-600 dark:text-gray-400 text-sm mb-4">
                                <i class="fas fa-envelope mr-2"></i><?php echo e($user->email); ?>

                            </p>
                            
                            <div class="flex justify-center gap-2 mb-6">
                                <span class="px-4 py-2 bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 rounded-full text-sm font-medium">
                                    <i class="fas fa-user-shield mr-1"></i><?php echo e(ucfirst($user->role)); ?>

                                </span>
                            </div>

                            <div class="border-t border-gray-200 dark:border-gray-700 pt-4 mt-4">
                                <div class="grid grid-cols-3 gap-4">
                                    <div class="text-center border-r border-gray-200 dark:border-gray-700">
                                        <h5 class="text-xl font-bold text-gray-800 dark:text-white mb-1"><?php echo e($stats['total'] ?? 0); ?></h5>
                                        <p class="text-gray-500 dark:text-gray-400 text-xs">Total</p>
                                    </div>
                                    <div class="text-center border-r border-gray-200 dark:border-gray-700">
                                        <h5 class="text-xl font-bold text-gray-800 dark:text-white mb-1"><?php echo e($stats['hadir'] ?? 0); ?></h5>
                                        <p class="text-gray-500 dark:text-gray-400 text-xs">Hadir</p>
                                    </div>
                                    <div class="text-center">
                                        <h5 class="text-xl font-bold text-gray-800 dark:text-white mb-1"><?php echo e($stats['percentage'] ?? 0); ?>%</h5>
                                        <p class="text-gray-500 dark:text-gray-400 text-xs">Rate</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Attendance History -->
                <div class="lg:col-span-2">
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg h-full">
                        <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                            <h4 class="text-lg font-bold text-gray-800 dark:text-white">
                                <i class="fas fa-history text-blue-600 dark:text-blue-400 mr-2"></i>Riwayat Absen Terbaru
                            </h4>
                        </div>
                        
                        <div class="p-0">
                            <?php if(isset($attendances) && $attendances->count() > 0): ?>
                                <div class="overflow-x-auto">
                                    <table class="w-full">
                                        <thead class="bg-gray-50 dark:bg-gray-700">
                                            <tr>
                                                <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Tanggal</th>
                                                <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Jam Masuk</th>
                                                <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Jam Pulang</th>
                                                <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                            <?php $__currentLoopData = $attendances; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attendance): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-200">
                                                <td class="px-4 py-4">
                                                    <div class="flex items-center">
                                                        <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900 rounded-full flex items-center justify-center mr-3 text-blue-600 dark:text-blue-400">
                                                            <i class="fas fa-calendar"></i>
                                                        </div>
                                                        <div>
                                                            <div class="font-semibold text-gray-800 dark:text-white"><?php echo e($attendance->created_at->format('d/m/Y')); ?></div>
                                                            <div class="text-sm text-gray-500 dark:text-gray-400"><?php echo e($attendance->created_at->format('l')); ?></div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="px-4 py-4">
                                                    <?php if($attendance->check_in): ?>
                                                        <div>
                                                            <div class="flex items-center text-green-600 dark:text-green-400 mb-1">
                                                                <i class="fas fa-sign-in-alt mr-2"></i>
                                                                <span class="font-semibold"><?php echo e($attendance->check_in->format('H:i')); ?></span>
                                                            </div>
                                                            <?php if($attendance->is_late): ?>
                                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200">
                                                                    <i class="fas fa-exclamation-triangle mr-1"></i>Terlambat
                                                                </span>
                                                            <?php endif; ?>
                                                        </div>
                                                    <?php else: ?>
                                                        <span class="text-gray-400 dark:text-gray-500">-</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="px-4 py-4">
                                                    <?php if($attendance->check_out): ?>
                                                        <div class="flex items-center text-red-600 dark:text-red-400">
                                                            <i class="fas fa-sign-out-alt mr-2"></i>
                                                            <span class="font-semibold"><?php echo e($attendance->check_out->format('H:i')); ?></span>
                                                        </div>
                                                    <?php else: ?>
                                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-cyan-100 dark:bg-cyan-900 text-cyan-800 dark:text-cyan-200">
                                                            <i class="fas fa-clock mr-1"></i>Belum Pulang
                                                        </span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="px-4 py-4">
                                                    <?php if($attendance->check_in && $attendance->check_out): ?>
                                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200">
                                                            <i class="fas fa-check-circle mr-1"></i>Selesai
                                                        </span>
                                                    <?php elseif($attendance->check_in): ?>
                                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200">
                                                            <i class="fas fa-clock mr-1"></i>Masuk
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200">
                                                            <i class="fas fa-times-circle mr-1"></i>Belum Absen
                                                        </span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="p-4 border-t border-gray-200 dark:border-gray-700">
                                    <?php echo e($attendances->links()); ?>

                                </div>
                            <?php else: ?>
                                <div class="text-center py-12">
                                    <div class="w-20 h-20 bg-blue-100 dark:bg-blue-900 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <i class="fas fa-clipboard-list text-3xl text-blue-600 dark:text-blue-400"></i>
                                    </div>
                                    <h5 class="text-gray-600 dark:text-gray-400 font-medium mb-2">Belum ada riwayat absen</h5>
                                    <p class="text-gray-500 dark:text-gray-500 text-sm">Silakan lakukan absensi untuk melihat riwayat</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Dark Mode Toggle
        const themeToggle = document.getElementById('themeToggle');
        
        // Check for saved theme preference or prefer-color-scheme
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
        
        themeToggle.addEventListener('click', () => {
            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
                localStorage.theme = 'light';
            } else {
                document.documentElement.classList.add('dark');
                localStorage.theme = 'dark';
            }
        });
    </script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?><?php /**PATH C:\laragon\www\absen-pegawai\resources\views/dashboard/pegawai.blade.php ENDPATH**/ ?>