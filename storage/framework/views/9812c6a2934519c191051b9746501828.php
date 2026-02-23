<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

        <title><?php echo e(config('app.name', 'Laravel')); ?> - <?php echo e($title ?? 'Dashboard'); ?></title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <!-- Scripts -->
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
        
        <!-- Custom Animation -->
        <style>
            .nav-item {
                transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            }
            .nav-item:hover {
                transform: translateX(5px);
            }
            .sidebar-scroll::-webkit-scrollbar {
                width: 4px;
            }
            .sidebar-scroll::-webkit-scrollbar-track {
                background: rgba(255, 255, 255, 0.05);
            }
            .sidebar-scroll::-webkit-scrollbar-thumb {
                background: rgba(255, 255, 255, 0.2);
                border-radius: 10px;
            }
            .sidebar-scroll::-webkit-scrollbar-thumb:hover {
                background: rgba(255, 255, 255, 0.3);
            }
        </style>
    </head>
    <body class="font-sans antialiased bg-gray-50 dark:bg-gray-900 transition-colors duration-300">
        <div class="min-h-screen flex flex-col">
            <!-- Sidebar -->
            <aside class="fixed left-0 top-0 h-screen w-64 bg-gradient-to-b from-gray-900 via-gray-800 to-gray-900 dark:from-gray-950 dark:via-gray-900 dark:to-gray-950 border-r border-gray-700/50 dark:border-gray-800 z-30 overflow-hidden flex flex-col">
                <!-- Logo Section -->
                <div class="p-5 border-b border-gray-700/50 dark:border-gray-800">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="bg-gradient-to-br from-blue-500 to-indigo-600 p-2.5 rounded-xl mr-3 shadow-lg shadow-blue-500/30">
                                <i class="fas fa-user-clock text-white text-lg"></i>
                            </div>
                            <div>
                                <h1 class="text-xl font-bold text-white">PT. RASAKAN ABADI</h1>
                                <p class="text-xs text-gray-400">Sistem Manajemen</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Clock Section -->
                <div class="p-4 border-b border-gray-700/50 dark:border-gray-800 bg-gradient-to-r from-gray-800/50 to-gray-900/50 dark:from-gray-900/50 dark:to-gray-950/50">
                    <div class="text-center">
                        <div class="text-xs font-medium text-gray-400 mb-1.5">
                            <i class="fas fa-clock mr-1"></i>Waktu Sekarang
                        </div>
                        <div id="clock" class="text-xl font-bold text-white tracking-wider"></div>
                        <div id="date" class="text-xs text-gray-500 mt-1"></div>
                    </div>
                </div>
                
                <!-- Navigation -->
                <nav class="flex-1 mt-4 px-3 overflow-y-auto sidebar-scroll">
                    <ul class="space-y-1">
                        <?php if(auth()->user()->isAdmin()): ?>
                            <!-- Dashboard Admin -->
                            <li>
                                <a href="<?php echo e(route('dashboard')); ?>" class="nav-item flex items-center p-3 rounded-xl <?php echo e(request()->routeIs('dashboard') ? 'bg-gradient-to-r from-blue-600 to-indigo-600 text-white shadow-lg shadow-blue-500/30' : 'text-gray-300 hover:bg-gray-700/50 hover:text-white'); ?>">
                                    <div class="w-8 h-8 rounded-lg flex items-center justify-center mr-3 <?php echo e(request()->routeIs('dashboard') ? 'bg-white/20' : 'bg-gray-700/50'); ?>">
                                        <i class="fas fa-tachometer-alt text-sm"></i>
                                    </div>
                                    <span class="font-medium">Dashboard</span>
                                </a>
                            </li>
                            
                            <!-- Data Pegawai -->
                            <li>
                                <a href="<?php echo e(route('admin.pegawai.index')); ?>" class="nav-item flex items-center p-3 rounded-xl <?php echo e(request()->routeIs('admin.pegawai.*') ? 'bg-gradient-to-r from-indigo-600 to-purple-600 text-white shadow-lg shadow-indigo-500/30' : 'text-gray-300 hover:bg-gray-700/50 hover:text-white'); ?>">
                                    <div class="w-8 h-8 rounded-lg flex items-center justify-center mr-3 <?php echo e(request()->routeIs('admin.pegawai.*') ? 'bg-white/20' : 'bg-gray-700/50'); ?>">
                                        <i class="fas fa-users text-sm"></i>
                                    </div>
                                    <span class="font-medium">Data Pegawai</span>
                                </a>
                            </li>

                            <!-- Data Absensi -->
                            <li>
                                <a href="<?php echo e(route('admin.absensi.index')); ?>" class="nav-item flex items-center p-3 rounded-xl <?php echo e(request()->routeIs('admin.absensi.*') ? 'bg-gradient-to-r from-green-600 to-emerald-600 text-white shadow-lg shadow-green-500/30' : 'text-gray-300 hover:bg-gray-700/50 hover:text-white'); ?>">
                                    <div class="w-8 h-8 rounded-lg flex items-center justify-center mr-3 <?php echo e(request()->routeIs('admin.absensi.*') ? 'bg-white/20' : 'bg-gray-700/50'); ?>">
                                        <i class="fas fa-clipboard-list text-sm"></i>
                                    </div>
                                    <span class="font-medium">Data Absensi</span>
                                </a>
                            </li>

                            <!-- Laporan -->
                            <li>
                                <a href="<?php echo e(route('admin.laporan.index')); ?>" class="nav-item flex items-center p-3 rounded-xl <?php echo e(request()->routeIs('admin.laporan.*') ? 'bg-gradient-to-r from-purple-600 to-pink-600 text-white shadow-lg shadow-purple-500/30' : 'text-gray-300 hover:bg-gray-700/50 hover:text-white'); ?>">
                                    <div class="w-8 h-8 rounded-lg flex items-center justify-center mr-3 <?php echo e(request()->routeIs('admin.laporan.*') ? 'bg-white/20' : 'bg-gray-700/50'); ?>">
                                        <i class="fas fa-file-alt text-sm"></i>
                                    </div>
                                    <span class="font-medium">Laporan</span>
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php if(auth()->user()->isPegawai()): ?>
                            <!-- Dashboard Pegawai -->
                            <li>
                                <a href="<?php echo e(route('dashboard')); ?>" class="nav-item flex items-center p-3 rounded-xl <?php echo e(request()->routeIs('dashboard') ? 'bg-gradient-to-r from-blue-600 to-indigo-600 text-white shadow-lg shadow-blue-500/30' : 'text-gray-300 hover:bg-gray-700/50 hover:text-white'); ?>">
                                    <div class="w-8 h-8 rounded-lg flex items-center justify-center mr-3 <?php echo e(request()->routeIs('dashboard') ? 'bg-white/20' : 'bg-gray-700/50'); ?>">
                                        <i class="fas fa-tachometer-alt text-sm"></i>
                                    </div>
                                    <span class="font-medium">Dashboard</span>
                                </a>
                            </li>

                            <!-- Absensi Saya -->
                            <li>
                                <a href="<?php echo e(route('pegawai.absensi.index')); ?>" class="nav-item flex items-center p-3 rounded-xl <?php echo e(request()->routeIs('pegawai.absensi.*') ? 'bg-gradient-to-r from-green-600 to-emerald-600 text-white shadow-lg shadow-green-500/30' : 'text-gray-300 hover:bg-gray-700/50 hover:text-white'); ?>">
                                    <div class="w-8 h-8 rounded-lg flex items-center justify-center mr-3 <?php echo e(request()->routeIs('pegawai.absensi.*') ? 'bg-white/20' : 'bg-gray-700/50'); ?>">
                                        <i class="fas fa-clipboard-list text-sm"></i>
                                    </div>
                                    <span class="font-medium">Absensi Saya</span>
                                </a>
                            </li>

                            <!-- Laporan Saya -->
                            <li>
                                <a href="<?php echo e(route('pegawai.laporan.index')); ?>" class="nav-item flex items-center p-3 rounded-xl <?php echo e(request()->routeIs('pegawai.laporan.*') ? 'bg-gradient-to-r from-purple-600 to-pink-600 text-white shadow-lg shadow-purple-500/30' : 'text-gray-300 hover:bg-gray-700/50 hover:text-white'); ?>">
                                    <div class="w-8 h-8 rounded-lg flex items-center justify-center mr-3 <?php echo e(request()->routeIs('pegawai.laporan.*') ? 'bg-white/20' : 'bg-gray-700/50'); ?>">
                                        <i class="fas fa-file-alt text-sm"></i>
                                    </div>
                                    <span class="font-medium">Laporan Saya</span>
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>

                <!-- User Profile Dropdown -->
                <div class="p-4 border-t border-gray-700/50 dark:border-gray-800 bg-gradient-to-r from-gray-800/50 to-gray-900/50 dark:from-gray-900/50 dark:to-gray-950/50">
                    <div x-data="{ open: false }" class="relative">
                        <!-- Profile Button -->
                        <button @click="open = !open" class="flex items-center w-full text-left focus:outline-none group">
                            <div class="flex items-center space-x-3 flex-1">
                                <div class="relative">
                                    <img class="h-11 w-11 rounded-full object-cover border-2 border-blue-500 group-hover:border-blue-400 transition-colors duration-300" 
                                         src="<?php echo e(auth()->user()->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode(auth()->user()->name).'&background=3b82f6&color=fff'); ?>" 
                                         alt="<?php echo e(auth()->user()->name); ?>">
                                    <span class="absolute bottom-0 right-0 block h-3 w-3 rounded-full bg-green-400 border-2 border-gray-800"></span>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-white font-medium text-sm truncate"><?php echo e(auth()->user()->name); ?></p>
                                    <p class="text-gray-400 text-xs truncate"><?php echo e(auth()->user()->email); ?></p>
                                </div>
                            </div>
                            <i class="fas fa-chevron-down text-gray-400 ml-2 transition-transform duration-300 group-hover:text-white" :class="{'rotate-180': open}"></i>
                        </button>

                        <!-- Dropdown Menu -->
                        <div x-show="open" @click.away="open = false" 
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                             x-transition:leave-end="opacity-0 scale-95 translate-y-2"
                             class="absolute bottom-full left-0 w-full mb-2 bg-gray-800 dark:bg-gray-900 border border-gray-700 dark:border-gray-800 rounded-xl shadow-2xl z-50 overflow-hidden">
                            <div class="py-2">
                                <a href="<?php echo e(route('profile.edit')); ?>" class="flex items-center px-4 py-2.5 text-gray-300 hover:text-white hover:bg-gray-700/50 transition-colors duration-200">
                                    <i class="fas fa-user-edit mr-3 text-blue-400"></i>
                                    <span>Edit Profile</span>
                                </a>
                                <?php if(auth()->user()->isPegawai()): ?>
                                <a href="<?php echo e(route('pegawai.profil.index')); ?>" class="flex items-center px-4 py-2.5 text-gray-300 hover:text-white hover:bg-gray-700/50 transition-colors duration-200">
                                    <i class="fas fa-user mr-3 text-green-400"></i>
                                    <span>Profil Saya</span>
                                </a>
                                <?php endif; ?>
                                <div class="border-t border-gray-700 my-1"></div>
                                <form method="POST" action="<?php echo e(route('logout')); ?>">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="flex items-center w-full px-4 py-2.5 text-gray-300 hover:text-white hover:bg-red-500/20 transition-colors duration-200">
                                        <i class="fas fa-sign-out-alt mr-3 text-red-400"></i>
                                        <span>Logout</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </aside>

            <!-- Main Content -->
            <div class="flex-1 md:ml-64 transition-all duration-300">
                <!-- Page Content -->
                <main class="p-6">
                    <?php echo e($slot); ?>

                </main>
            </div>
        </div>

        <!-- Clock Script -->
        <script>
            function updateClock() {
                const now = new Date();
                const hours = String(now.getHours()).padStart(2, '0');
                const minutes = String(now.getMinutes()).padStart(2, '0');
                const seconds = String(now.getSeconds()).padStart(2, '0');
                const timeString = `${hours}:${minutes}:${seconds}`;
                
                // Update time
                const clockElement = document.getElementById('clock');
                if (clockElement) {
                    clockElement.textContent = timeString;
                }
                
                // Update date
                const dateElement = document.getElementById('date');
                if (dateElement) {
                    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
                    const dateString = now.toLocaleDateString('id-ID', options);
                    dateElement.textContent = dateString;
                }
            }
            
            // Update clock immediately
            updateClock();
            
            // Update clock every second
            setInterval(updateClock, 1000);
        </script>
    </body>
</html><?php /**PATH C:\laragon\www\absen-pegawai\resources\views/layouts/app.blade.php ENDPATH**/ ?>