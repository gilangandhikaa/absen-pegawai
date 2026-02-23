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
     <?php $__env->slot('title', null, []); ?> Dashboard Admin <?php $__env->endSlot(); ?>

     <?php $__env->slot('header', null, []); ?> 
        <h2 class="font-bold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            <?php echo e(__('Dashboard Admin')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="min-h-screen bg-gray-50 dark:bg-gray-900 transition-colors duration-300">
        <div class="py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Header with Dark Mode Toggle -->
                <div class="mb-6 flex justify-between items-center">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-800 dark:text-white">
                            <i class="fas fa-tachometer-alt text-blue-600 dark:text-blue-400 mr-2"></i>Dashboard Admin
                        </h3>
                        <p class="text-gray-600 dark:text-gray-400 mt-1">Kelola pengguna dan monitoring sistem</p>
                    </div>
                    <button id="themeToggle" class="w-12 h-12 rounded-full border-2 border-blue-600 dark:border-blue-400 text-blue-600 dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-gray-800 transition-all duration-300 flex items-center justify-center">
                        <i class="fas fa-moon dark:hidden"></i>
                        <i class="fas fa-sun hidden dark:block"></i>
                    </button>
                </div>

                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <!-- Total Users -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 dark:text-gray-400 text-sm font-bold uppercase mb-1">Total Users</p>
                                <h3 class="text-3xl font-bold text-blue-600 dark:text-blue-400"><?php echo e($stats['total_users'] ?? 0); ?></h3>
                            </div>
                            <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center text-white text-2xl shadow-lg hover:scale-110 transition-transform duration-300">
                                <i class="fas fa-users"></i>
                            </div>
                        </div>
                        <div class="mt-4">
                            <div class="flex items-center text-sm">
                                <span class="text-green-600 dark:text-green-400 font-medium">
                                    <i class="fas fa-arrow-up mr-1"></i><?php echo e($stats['active_users'] ?? 0); ?>

                                </span>
                                <span class="text-gray-500 dark:text-gray-400 ml-2">active now</span>
                            </div>
                        </div>
                    </div>

                    <!-- Active Users -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 dark:text-gray-400 text-sm font-bold uppercase mb-1">Active Users</p>
                                <h3 class="text-3xl font-bold text-green-600 dark:text-green-400"><?php echo e($stats['active_users'] ?? 0); ?></h3>
                            </div>
                            <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl flex items-center justify-center text-white text-2xl shadow-lg hover:scale-110 transition-transform duration-300">
                                <i class="fas fa-user-check"></i>
                            </div>
                        </div>
                        <div class="mt-4">
                            <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-1">
                                <div class="bg-green-600 dark:bg-green-400 h-1 rounded-full transition-all duration-500" style="width: <?php echo e($stats['total_users'] > 0 ? (($stats['active_users'] ?? 0) / $stats['total_users'] * 100) : 0); ?>%"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Pegawai -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 dark:text-gray-400 text-sm font-bold uppercase mb-1">Pegawai</p>
                                <h3 class="text-3xl font-bold text-purple-600 dark:text-purple-400"><?php echo e($stats['pegawai_count'] ?? 0); ?></h3>
                            </div>
                            <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-violet-600 rounded-2xl flex items-center justify-center text-white text-2xl shadow-lg hover:scale-110 transition-transform duration-300">
                                <i class="fas fa-user-tie"></i>
                            </div>
                        </div>
                        <div class="mt-4">
                            <div class="flex items-center text-sm">
                                <span class="text-purple-600 dark:text-purple-400 font-medium">
                                    <i class="fas fa-building mr-1"></i>Staff
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Admin -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 dark:text-gray-400 text-sm font-bold uppercase mb-1">Admin</p>
                                <h3 class="text-3xl font-bold text-amber-600 dark:text-amber-400"><?php echo e($stats['admin_count'] ?? 0); ?></h3>
                            </div>
                            <div class="w-16 h-16 bg-gradient-to-br from-amber-500 to-orange-600 rounded-2xl flex items-center justify-center text-white text-2xl shadow-lg hover:scale-110 transition-transform duration-300">
                                <i class="fas fa-user-shield"></i>
                            </div>
                        </div>
                        <div class="mt-4">
                            <div class="flex items-center text-sm">
                                <span class="text-amber-600 dark:text-amber-400 font-medium">
                                    <i class="fas fa-crown mr-1"></i>Administrators
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Daftar Pengguna -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden">
                    <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                        <div class="flex justify-between items-center flex-wrap gap-4">
                            <div>
                                <h3 class="text-xl font-bold text-gray-800 dark:text-white">
                                    <i class="fas fa-users text-blue-600 dark:text-blue-400 mr-2"></i>Daftar Pengguna
                                </h3>
                                <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">Kelola semua pengguna sistem</p>
                            </div>
                            <a href="<?php echo e(route('admin.pegawai.create')); ?>" class="bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white px-6 py-2.5 rounded-xl transition-all duration-300 flex items-center shadow-lg hover:shadow-xl hover:-translate-y-0.5">
                                <i class="fas fa-plus mr-2"></i>Tambah Pegawai
                            </a>
                        </div>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Nama</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Email</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Role</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Absen</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-200">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-12 w-12 relative">
                                                <img class="h-12 w-12 rounded-full object-cover border-2 border-blue-500 dark:border-blue-400" 
                                                     src="<?php echo e($user->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=3b82f6&color=fff'); ?>" 
                                                     alt="<?php echo e($user->name); ?>">
                                                <span class="absolute bottom-0 right-0 w-3 h-3 bg-<?php echo e($user->is_active ? 'green' : 'gray'); ?>-500 border-2 border-white dark:border-gray-800 rounded-full"></span>
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-semibold text-gray-900 dark:text-white"><?php echo e($user->name); ?></div>
                                                <div class="text-xs text-gray-500 dark:text-gray-400">ID: <?php echo e($user->id); ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center text-sm text-gray-600 dark:text-gray-300">
                                            <i class="fas fa-envelope text-gray-400 mr-2"></i>
                                            <?php echo e($user->email); ?>

                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <?php if($user->role === 'admin'): ?>
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-300">
                                                <i class="fas fa-user-shield mr-1"></i><?php echo e($user->role_label); ?>

                                            </span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300">
                                                <i class="fas fa-user-tie mr-1"></i><?php echo e($user->role_label); ?>

                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <?php if($user->is_active): ?>
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300">
                                                <i class="fas fa-check-circle mr-1"></i><?php echo e($user->status_label); ?>

                                            </span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300">
                                                <i class="fas fa-times-circle mr-1"></i><?php echo e($user->status_label); ?>

                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="w-20 bg-gray-200 dark:bg-gray-700 rounded-full h-2 mr-2">
                                                <div class="bg-blue-600 dark:bg-blue-400 h-2 rounded-full" style="width: <?php echo e($user->attendances->count() > 0 ? min($user->attendances->count() * 10, 100) : 0); ?>%"></div>
                                            </div>
                                            <span class="text-sm font-medium text-gray-700 dark:text-gray-300"><?php echo e($user->attendances->count()); ?></span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center gap-2">
                                            <a href="<?php echo e(route('admin.pegawai.show', $user)); ?>" 
                                               class="inline-flex items-center px-3 py-1.5 bg-blue-100 dark:bg-blue-900 text-blue-700 dark:text-blue-300 rounded-lg text-sm font-medium hover:bg-blue-200 dark:hover:bg-blue-800 transition-colors duration-200">
                                                <i class="fas fa-eye mr-1"></i>Detail
                                            </a>
                                            <a href="<?php echo e(route('admin.pegawai.edit', $user)); ?>" 
                                               class="inline-flex items-center px-3 py-1.5 bg-amber-100 dark:bg-amber-900 text-amber-700 dark:text-amber-300 rounded-lg text-sm font-medium hover:bg-amber-200 dark:hover:bg-amber-800 transition-colors duration-200">
                                                <i class="fas fa-edit mr-1"></i>Edit
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center">
                                        <div class="w-20 h-20 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center mx-auto mb-4">
                                            <i class="fas fa-users text-3xl text-gray-400 dark:text-gray-500"></i>
                                        </div>
                                        <h5 class="text-gray-600 dark:text-gray-400 font-medium mb-2">Belum ada pengguna</h5>
                                        <p class="text-gray-500 dark:text-gray-500 text-sm">Mulai dengan menambahkan pegawai baru</p>
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <?php if($users->hasPages()): ?>
                    <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700">
                        <?php echo e($users->links()); ?>

                    </div>
                    <?php endif; ?>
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
<?php endif; ?><?php /**PATH C:\laragon\www\absen-pegawai\resources\views/dashboard/admin.blade.php ENDPATH**/ ?>