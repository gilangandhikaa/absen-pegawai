<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - <?php echo e(config('app.name', 'Laravel')); ?></title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Styles -->
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="bg-gradient-to-br from-blue-500 via-indigo-600 to-purple-700 dark:bg-gray-900 flex items-center justify-center min-h-screen p-4">
    <div class="w-full max-w-md">
        <!-- Logo & Branding -->
        <div class="mb-8 text-center">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-white/20 backdrop-blur-sm mb-4">
                <i class="bi bi-box text-4xl text-white"></i>
            </div>
            <h1 class="text-3xl font-bold text-white mb-2">ABSENSI</h1>
            <p class="text-white/80">Sistem Absensi Karyawan</p>
        </div>

        <!-- Login Card -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-2xl overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-indigo-600 to-purple-700 px-6 py-4">
                <h2 class="text-xl font-semibold text-white">Selamat Datang Kembali</h2>
                <p class="text-white/80 text-sm mt-1">Masukkan kredensial Anda untuk masuk</p>
            </div>

            <!-- Form -->
            <div class="p-6">
                <?php if($errors->any()): ?>
                    <div class="mb-4 p-3 bg-red-50 dark:bg-red-900/20 text-red-700 dark:text-red-400 rounded-lg text-sm border border-red-200 dark:border-red-800">
                        <i class="bi bi-exclamation-triangle me-2"></i><?php echo e($errors->first()); ?>

                    </div>
                <?php endif; ?>

                <form method="POST" action="<?php echo e(route('login')); ?>" class="space-y-5">
                    <?php echo csrf_field(); ?>

                    <!-- Email Field -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            <i class="bi bi-envelope me-2 text-indigo-600"></i>Email
                        </label>
                        <div class="relative">
                            <input
                                type="email"
                                id="email"
                                name="email"
                                required
                                autofocus
                                autocomplete="email"
                                value="<?php echo e(old('email')); ?>"
                                class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition"
                                placeholder="nama@email.com"
                            >
                        </div>
                    </div>

                    <!-- Password Field -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            <i class="bi bi-lock me-2 text-indigo-600"></i>Kata Sandi
                        </label>
                        <div class="relative">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition"
                                placeholder="••••••••"
                            >
                        </div>
                    </div>

                    <!-- Remember Me & Forgot Password -->
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input
                                type="checkbox"
                                id="remember"
                                name="remember"
                                class="rounded border-gray-300 dark:border-gray-600 text-indigo-600 focus:ring-indigo-500 focus:ring-offset-0 dark:focus:ring-offset-gray-800"
                            >
                            <label for="remember" class="text-sm text-gray-700 dark:text-gray-300 ms-2">Ingat saya</label>
                        </div>
                        <?php if(Route::has('password.request')): ?>
                            <a href="<?php echo e(route('password.request')); ?>" class="text-sm text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300 font-medium">
                                Lupa kata sandi?
                            </a>
                        <?php endif; ?>
                    </div>

                    <!-- Submit Button -->
                    <button
                        type="submit"
                        class="w-full mt-2 px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-700 text-white font-semibold rounded-lg hover:from-indigo-700 hover:to-purple-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition-all transform hover:scale-[1.02] shadow-lg"
                    >
                        <i class="bi bi-box-arrow-in-right me-2"></i>Masuk Sekarang
                    </button>
                </form>

                <!-- Register Link -->
                <?php if(Route::has('register')): ?>
                    <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700 text-center">
                        <p class="text-sm text-gray-600 dark:text-gray-400">
                            Belum punya akun?
                            <a href="<?php echo e(route('register')); ?>" class="text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300 font-medium ms-1">
                                Daftar di sini
                            </a>
                        </p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Footer -->
            <div class="px-6 py-4 bg-gray-50 dark:bg-gray-700/50 border-t border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-center gap-2 text-xs text-gray-500 dark:text-gray-400">
                    <i class="bi bi-shield-check"></i>
                    <span>Keamanan terjamin • <?php echo e(date('Y')); ?> ABSENSI</span>
                </div>
            </div>
        </div>

        <!-- Info Box (Optional) -->
        <div class="mt-6 bg-white/10 backdrop-blur-sm rounded-lg p-4 text-white/90">
            <div class="flex items-start gap-3">
                <i class="bi bi-info-circle text-2xl mt-0.5"></i>
                <div class="text-sm">
                    <p class="font-medium mb-1">Tips Keamanan:</p>
                    <ul class="list-disc list-inside space-y-1 text-xs">
                        <li>Jangan bagikan password Anda kepada siapapun</li>
                        <li>Gunakan password yang kuat dan unik</li>
                        <li>Logout jika menggunakan komputer bersama</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</body>
</html><?php /**PATH C:\laragon\www\absen-pegawai\resources\views/welcome.blade.php ENDPATH**/ ?>