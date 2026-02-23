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
     <?php $__env->slot('title', null, []); ?> Profile Settings <?php $__env->endSlot(); ?>

     <?php $__env->slot('header', null, []); ?> 
        <h2 class="font-bold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            <?php echo e(__('Profile')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="min-h-screen bg-gray-50 dark:bg-gray-900 transition-colors duration-300">
        <div class="py-8">
            <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <!-- Page Header -->
                <div class="mb-6">
                    <h3 class="text-2xl font-bold text-gray-800 dark:text-white">
                        <i class="fas fa-user-cog text-blue-600 dark:text-blue-400 mr-2"></i>Pengaturan Profil
                    </h3>
                    <p class="text-gray-600 dark:text-gray-400 mt-1">Kelola informasi profil dan keamanan akun Anda</p>
                </div>

                <!-- Profile Information -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden">
                    <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center text-white mr-4 shadow-lg">
                                <i class="fas fa-user text-xl"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-gray-800 dark:text-white">Informasi Profil</h4>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Update informasi akun Anda</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="max-w-xl">
                            <?php echo $__env->make('profile.partials.update-profile-information-form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        </div>
                    </div>
                </div>

                <!-- Change Password -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden">
                    <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl flex items-center justify-center text-white mr-4 shadow-lg">
                                <i class="fas fa-lock text-xl"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-gray-800 dark:text-white">Ubah Password</h4>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Pastikan password Anda aman</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="max-w-xl">
                            <?php echo $__env->make('profile.partials.update-password-form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        </div>
                    </div>
                </div>

                <!-- Delete Account -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden">
                    <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-gradient-to-br from-red-500 to-rose-600 rounded-xl flex items-center justify-center text-white mr-4 shadow-lg">
                                <i class="fas fa-trash-alt text-xl"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-gray-800 dark:text-white">Hapus Akun</h4>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Hapus akun Anda secara permanen</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="max-w-xl">
                            <?php echo $__env->make('profile.partials.delete-user-form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Form Styling */
        .form-input {
            @apply w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300;
        }

        .form-label {
            @apply block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2;
        }

        .form-error {
            @apply text-red-500 dark:text-red-400 text-sm mt-1;
        }

        .btn-primary {
            @apply bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold px-6 py-3 rounded-xl transition-all duration-300 shadow-lg hover:shadow-xl hover:-translate-y-0.5;
        }

        .btn-danger {
            @apply bg-gradient-to-r from-red-600 to-rose-600 hover:from-red-700 hover:to-rose-700 text-white font-semibold px-6 py-3 rounded-xl transition-all duration-300 shadow-lg hover:shadow-xl hover:-translate-y-0.5;
        }

        .btn-secondary {
            @apply bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600 text-gray-800 dark:text-white font-semibold px-6 py-3 rounded-xl transition-all duration-300;
        }

        /* Card Hover Effects */
        .bg-white.dark\:bg-gray-800 {
            transition: all 0.3s ease;
        }

        .bg-white.dark\:bg-gray-800:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        /* Section Divider */
        .border-gray-200.dark\:border-gray-700 {
            transition: border-color 0.3s ease;
        }

        /* Input Focus States */
        input:focus, textarea:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
        }

        /* Custom Scrollbar for forms */
        .max-w-xl::-webkit-scrollbar {
            width: 6px;
        }

        .max-w-xl::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.05);
            border-radius: 10px;
        }

        .max-w-xl::-webkit-scrollbar-thumb {
            background: rgba(59, 130, 246, 0.3);
            border-radius: 10px;
        }

        .max-w-xl::-webkit-scrollbar-thumb:hover {
            background: rgba(59, 130, 246, 0.5);
        }
    </style>

    <script>
        // Add confirmation for delete account
        document.querySelectorAll('form[action*="destroy"]').forEach(form => {
            form.addEventListener('submit', function(e) {
                if (!confirm('Apakah Anda yakin ingin menghapus akun? Tindakan ini tidak dapat dibatalkan.')) {
                    e.preventDefault();
                }
            });
        });

        // Add password strength indicator (optional enhancement)
        const passwordInputs = document.querySelectorAll('input[type="password"]');
        passwordInputs.forEach(input => {
            input.addEventListener('input', function() {
                const password = this.value;
                const strength = calculatePasswordStrength(password);
                updateStrengthIndicator(this, strength);
            });
        });

        function calculatePasswordStrength(password) {
            let strength = 0;
            if (password.length >= 8) strength++;
            if (password.match(/[a-z]/)) strength++;
            if (password.match(/[A-Z]/)) strength++;
            if (password.match(/[0-9]/)) strength++;
            if (password.match(/[^a-zA-Z0-9]/)) strength++;
            return strength;
        }

        function updateStrengthIndicator(input, strength) {
            // Remove existing indicator if any
            const existingIndicator = input.parentNode.querySelector('.password-strength');
            if (existingIndicator) existingIndicator.remove();

            if (input.name.includes('password') && input.value.length > 0) {
                const indicator = document.createElement('div');
                indicator.className = 'password-strength mt-2 text-sm';
                
                const colors = ['bg-red-500', 'bg-orange-500', 'bg-yellow-500', 'bg-green-500', 'bg-green-600'];
                const labels = ['Sangat Lemah', 'Lemah', 'Cukup', 'Kuat', 'Sangat Kuat'];
                
                indicator.innerHTML = `
                    <div class="flex items-center gap-2">
                        <div class="flex-1 h-2 bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden">
                            <div class="h-full ${colors[strength - 1] || 'bg-gray-300'} transition-all duration-300" style="width: ${(strength / 5) * 100}%"></div>
                        </div>
                        <span class="text-gray-600 dark:text-gray-400 whitespace-nowrap">${labels[strength - 1] || 'N/A'}</span>
                    </div>
                `;
                
                input.parentNode.appendChild(indicator);
            }
        }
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
<?php endif; ?><?php /**PATH C:\laragon\www\absen-pegawai\resources\views/profile/edit.blade.php ENDPATH**/ ?>