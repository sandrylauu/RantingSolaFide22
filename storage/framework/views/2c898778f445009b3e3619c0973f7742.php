<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Keuangan Kas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        .hero-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
        .floating {
            animation: floating 3s ease-in-out infinite;
        }
        @keyframes floating {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
            100% { transform: translateY(0px); }
        }
        .blob {
            position: absolute;
            filter: blur(40px);
            z-index: -1;
            opacity: 0.4;
            animation: blob-bounce 5s infinite;
        }
        @keyframes blob-bounce {
            0%, 100% { transform: translateY(0) scale(1); }
            50% { transform: translateY(-20px) scale(1.1); }
        }
        .glass {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>
<body class="bg-white">
    
    <!-- Navbar -->
    <nav class="fixed w-full bg-white/90 backdrop-blur-md shadow-md z-50 transition-all duration-300">
        <div class="container mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-wallet text-white text-xl"></i>
                    </div>
                    <span class="font-bold text-xl text-gray-800">Sistem Kas</span>
                </div>
                <div class="hidden md:flex space-x-8">
                    <a href="#home" class="text-gray-600 hover:text-indigo-600 transition font-medium">Home</a>
                    <a href="#features" class="text-gray-600 hover:text-indigo-600 transition font-medium">Fitur</a>
                    <a href="#roles" class="text-gray-600 hover:text-indigo-600 transition font-medium">Peran</a>
                    <a href="#contact" class="text-gray-600 hover:text-indigo-600 transition font-medium">Kontak</a>
                </div>
                <div class="space-x-3">
                    <?php if(Route::has('login')): ?>
                        <?php if(auth()->guard()->check()): ?>
                            <a href="<?php echo e(url('/dashboard')); ?>" class="px-5 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition shadow-md">
                                Dashboard
                            </a>
                        <?php else: ?>
                            <a href="<?php echo e(route('login')); ?>" class="px-5 py-2 text-gray-600 hover:text-indigo-600 transition font-medium">Login</a>
                            <?php if(Route::has('register')): ?>
                                <a href="<?php echo e(route('register')); ?>" class="px-5 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg hover:from-indigo-700 hover:to-purple-700 transition shadow-lg">
                                    Daftar
                                </a>
                            <?php endif; ?>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="relative pt-32 pb-20 hero-gradient overflow-hidden">
        <!-- Decorative blobs -->
        <div class="blob bg-purple-400 w-64 h-64 rounded-full top-20 left-10"></div>
        <div class="blob bg-indigo-400 w-72 h-72 rounded-full bottom-20 right-10" style="animation-delay: 1s;"></div>
        
        <div class="container mx-auto px-6 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <div class="text-white">
                    <div class="inline-block px-4 py-2 bg-white/20 rounded-full text-sm font-semibold mb-4 backdrop-blur-sm">
                        ✨ Solusi Keuangan Modern
                    </div>
                    <h1 class="text-5xl md:text-6xl font-bold leading-tight mb-6">
                        Kelola Keuangan Kas <br>
                        <span class="text-yellow-300">Lebih Mudah & Transparan</span>
                    </h1>
                    <p class="text-lg text-indigo-100 mb-8 leading-relaxed">
                        Sistem informasi keuangan kas yang membantu organisasi Anda mengelola pemasukan, pengeluaran, dan laporan keuangan secara real-time dengan antarmuka yang intuitif.
                    </p>
                    <div class="flex flex-wrap gap-4">
                        <a href="<?php echo e(route('register')); ?>" class="px-8 py-4 bg-white text-indigo-600 rounded-xl font-bold hover:bg-gray-100 transition shadow-xl transform hover:scale-105">
                            <i class="fas fa-rocket mr-2"></i> Mulai Sekarang
                        </a>
                        <a href="#features" class="px-8 py-4 glass text-white rounded-xl font-bold hover:bg-white/20 transition border-2 border-white/30">
                            Pelajari Lebih Lanjut
                        </a>
                    </div>
                    <div class="mt-8 flex items-center space-x-6 text-indigo-200 text-sm">
                        <span><i class="fas fa-check-circle mr-2"></i> Gratis digunakan</span>
                        <span><i class="fas fa-check-circle mr-2"></i> Aman & Terpercaya</span>
                    </div>
                </div>
                <div class="floating">
                    <div class="glass rounded-3xl p-8 shadow-2xl">
                        <div class="flex items-center justify-between mb-6">
                            <div>
                                <p class="text-indigo-200 text-sm">Saldo Kas Saat Ini</p>
                                <p class="text-3xl font-bold text-white mt-1">Rp 15.250.000</p>
                            </div>
                            <div class="w-12 h-12 bg-green-500 rounded-full flex items-center justify-center">
                                <i class="fas fa-wallet text-white text-xl"></i>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div class="flex items-center justify-between p-3 bg-white/10 rounded-xl">
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center">
                                        <i class="fas fa-arrow-down text-white text-sm"></i>
                                    </div>
                                    <span class="text-white text-sm">Pemasukan</span>
                                </div>
                                <span class="text-green-300 font-bold">+ Rp 5.000.000</span>
                            </div>
                            <div class="flex items-center justify-between p-3 bg-white/10 rounded-xl">
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 bg-red-500 rounded-full flex items-center justify-center">
                                        <i class="fas fa-arrow-up text-white text-sm"></i>
                                    </div>
                                    <span class="text-white text-sm">Pengeluaran</span>
                                </div>
                                <span class="text-red-300 font-bold">- Rp 2.500.000</span>
                            </div>
                        </div>
                        <div class="mt-6 pt-6 border-t border-white/20">
                            <div class="flex items-center justify-between">
                                <span class="text-indigo-200 text-sm">Realisasi Anggaran</span>
                                <span class="text-white font-bold">78%</span>
                            </div>
                            <div class="w-full bg-white/20 rounded-full h-2 mt-2">
                                <div class="bg-gradient-to-r from-green-400 to-blue-500 h-2 rounded-full" style="width: 78%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-24 bg-gradient-to-b from-gray-50 to-white">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <span class="inline-block px-4 py-2 bg-indigo-100 text-indigo-700 rounded-full text-sm font-semibold mb-4">
                    Fitur Unggulan
                </span>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">Kenapa Memilih Kami?</h2>
                <p class="text-gray-600 max-w-2xl mx-auto text-lg">Semua fitur dirancang untuk memudahkan pengelolaan keuangan kas organisasi Anda dengan teknologi terkini</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white rounded-2xl p-8 shadow-xl card-hover border border-gray-100 group">
                    <div class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition">
                        <i class="fas fa-chart-line text-2xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Dashboard Real-time</h3>
                    <p class="text-gray-600 leading-relaxed">Pantau pemasukan, pengeluaran, dan saldo kas secara real-time dengan visualisasi data yang menarik dan mudah dipahami.</p>
                </div>
                <div class="bg-white rounded-2xl p-8 shadow-xl card-hover border border-gray-100 group">
                    <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-teal-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition">
                        <i class="fas fa-file-alt text-2xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Laporan Lengkap</h3>
                    <p class="text-gray-600 leading-relaxed">Generate laporan keuangan dalam format PDF & Excel dengan satu klik. Siap untuk presentasi dan audit.</p>
                </div>
                <div class="bg-white rounded-2xl p-8 shadow-xl card-hover border border-gray-100 group">
                    <div class="w-16 h-16 bg-gradient-to-br from-red-500 to-orange-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition">
                        <i class="fas fa-users text-2xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Multi Role User</h3>
                    <p class="text-gray-600 leading-relaxed">3 level akses yang disesuaikan: Ketua (Superadmin), Bendahara (Admin), dan Anggota (User) dengan permission yang jelas.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Roles Section -->
    <section id="roles" class="py-24 bg-white">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <span class="inline-block px-4 py-2 bg-purple-100 text-purple-700 rounded-full text-sm font-semibold mb-4">
                    Peran Pengguna
                </span>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">3 Peran Pengguna</h2>
                <p class="text-gray-600 max-w-2xl mx-auto text-lg">Setiap peran memiliki akses dan fungsi yang berbeda sesuai kebutuhan organisasi Anda</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Superadmin Card -->
                <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-2xl p-8 text-white shadow-2xl card-hover relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -mr-16 -mt-16"></div>
                    <i class="fas fa-crown text-5xl mb-4 block"></i>
                    <h3 class="text-2xl font-bold mb-2">Superadmin</h3>
                    <p class="text-red-100 mb-6 font-medium">Ketua Organisasi</p>
                    <ul class="space-y-3 text-sm">
                        <li class="flex items-center"><i class="fas fa-check-circle mr-3 text-red-200"></i> Validasi Pengajuan Transaksi</li>
                        <li class="flex items-center"><i class="fas fa-check-circle mr-3 text-red-200"></i> Arsip Keuangan</li>
                        <li class="flex items-center"><i class="fas fa-check-circle mr-3 text-red-200"></i> Ringkasan Keuangan</li>
                        <li class="flex items-center"><i class="fas fa-check-circle mr-3 text-red-200"></i> Laporan Anggaran vs Realisasi</li>
                        <li class="flex items-center"><i class="fas fa-check-circle mr-3 text-red-200"></i> Manajemen User</li>
                    </ul>
                </div>
                <!-- Admin Card -->
                <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl p-8 text-white shadow-2xl card-hover relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -mr-16 -mt-16"></div>
                    <i class="fas fa-user-tie text-5xl mb-4 block"></i>
                    <h3 class="text-2xl font-bold mb-2">Admin</h3>
                    <p class="text-blue-100 mb-6 font-medium">Bendahara</p>
                    <ul class="space-y-3 text-sm">
                        <li class="flex items-center"><i class="fas fa-check-circle mr-3 text-blue-200"></i> Kelola Transaksi Masuk/Keluar</li>
                        <li class="flex items-center"><i class="fas fa-check-circle mr-3 text-blue-200"></i> Kelola Kategori Anggaran</li>
                        <li class="flex items-center"><i class="fas fa-check-circle mr-3 text-blue-200"></i> Laporan Keuangan Lengkap</li>
                        <li class="flex items-center"><i class="fas fa-check-circle mr-3 text-blue-200"></i> Laporan Anggaran</li>
                        <li class="flex items-center"><i class="fas fa-check-circle mr-3 text-blue-200"></i> Arsip & Backup Data</li>
                    </ul>
                </div>
                <!-- User Card -->
                <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-2xl p-8 text-white shadow-2xl card-hover relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -mr-16 -mt-16"></div>
                    <i class="fas fa-users text-5xl mb-4 block"></i>
                    <h3 class="text-2xl font-bold mb-2">User</h3>
                    <p class="text-green-100 mb-6 font-medium">Anggota Biasa</p>
                    <ul class="space-y-3 text-sm">
                        <li class="flex items-center"><i class="fas fa-check-circle mr-3 text-green-200"></i> Info Saldo Kas Real-time</li>
                        <li class="flex items-center"><i class="fas fa-check-circle mr-3 text-green-200"></i> Laporan Keuangan</li>
                        <li class="flex items-center"><i class="fas fa-check-circle mr-3 text-green-200"></i> Pantau Riwayat Transaksi</li>
                        <li class="flex items-center"><i class="fas fa-check-circle mr-3 text-green-200"></i> Transparansi Penggunaan Dana</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-20 bg-gradient-to-r from-indigo-900 to-purple-900 text-white relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-0 left-0 w-64 h-64 bg-white rounded-full -ml-32 -mt-32"></div>
            <div class="absolute bottom-0 right-0 w-96 h-96 bg-white rounded-full -mr-48 -mb-48"></div>
        </div>
        <div class="container mx-auto px-6 relative z-10">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold mb-2">Dipercaya Oleh Ribuan Organisasi</h2>
                <p class="text-indigo-300">Bergabunglah dengan komunitas yang terus berkembang</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 text-center">
                <div class="p-6">
                    <i class="fas fa-chart-line text-4xl mb-3 text-yellow-400"></i>
                    <h3 class="text-3xl font-bold">Real-time</h3>
                    <p class="text-indigo-300 mt-1">Update Data Instan</p>
                </div>
                <div class="p-6">
                    <i class="fas fa-shield-alt text-4xl mb-3 text-yellow-400"></i>
                    <h3 class="text-3xl font-bold">Aman</h3>
                    <p class="text-indigo-300 mt-1">Enkripsi Data Tingkat Tinggi</p>
                </div>
                <div class="p-6">
                    <i class="fas fa-file-export text-4xl mb-3 text-yellow-400"></i>
                    <h3 class="text-3xl font-bold">Lengkap</h3>
                    <p class="text-indigo-300 mt-1">Export PDF & Excel</p>
                </div>
                <div class="p-6">
                    <i class="fas fa-headset text-4xl mb-3 text-yellow-400"></i>
                    <h3 class="text-3xl font-bold">Support</h3>
                    <p class="text-indigo-300 mt-1">Bantuan 24/7</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-24 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 relative overflow-hidden">
        <div class="absolute inset-0 opacity-20">
            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-white rounded-full"></div>
        </div>
        <div class="container mx-auto px-6 text-center relative z-10">
            <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">Siap Mengelola Keuangan Kas?</h2>
            <p class="text-indigo-100 mb-10 max-w-2xl mx-auto text-lg">Daftar sekarang dan rasakan kemudahan mengelola keuangan organisasi Anda dengan sistem yang modern dan terpercaya.</p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="<?php echo e(route('register')); ?>" class="px-10 py-4 bg-white text-indigo-600 rounded-xl font-bold hover:bg-gray-100 transition shadow-2xl transform hover:scale-105">
                    <i class="fas fa-user-plus mr-2"></i> Daftar Sekarang - Gratis!
                </a>
                <a href="<?php echo e(route('login')); ?>" class="px-10 py-4 glass text-white rounded-xl font-bold hover:bg-white/20 transition border-2 border-white/30">
                    <i class="fas fa-sign-in-alt mr-2"></i> Login
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-16">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10 mb-10">
                <div>
                    <div class="flex items-center space-x-2 mb-6">
                        <div class="w-10 h-10 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-wallet text-white text-xl"></i>
                        </div>
                        <span class="font-bold text-xl">Sistem Kas</span>
                    </div>
                    <p class="text-gray-400 text-sm leading-relaxed">Mudah, Cepat, dan Transparan. Solusi terbaik untuk pengelolaan keuangan kas organisasi Anda.</p>
                    <div class="flex space-x-4 mt-6">
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-indigo-600 transition">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-indigo-600 transition">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-indigo-600 transition">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>
                <div>
                    <h4 class="font-bold mb-6 text-lg">Menu</h4>
                    <ul class="space-y-3 text-sm text-gray-400">
                        <li><a href="#home" class="hover:text-white transition">Home</a></li>
                        <li><a href="#features" class="hover:text-white transition">Fitur</a></li>
                        <li><a href="#roles" class="hover:text-white transition">Peran</a></li>
                        <li><a href="#contact" class="hover:text-white transition">Kontak</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-6 text-lg">Fitur</h4>
                    <ul class="space-y-3 text-sm text-gray-400">
                        <li><i class="fas fa-check mr-2 text-green-500"></i> Dashboard Real-time</li>
                        <li><i class="fas fa-check mr-2 text-green-500"></i> Laporan Keuangan</li>
                        <li><i class="fas fa-check mr-2 text-green-500"></i> Multi Role User</li>
                        <li><i class="fas fa-check mr-2 text-green-500"></i> Export PDF & Excel</li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-6 text-lg">Kontak</h4>
                    <ul class="space-y-3 text-sm text-gray-400">
                        <li><i class="fas fa-envelope mr-2 text-indigo-500"></i> info@sistemkas.com</li>
                        <li><i class="fas fa-phone mr-2 text-indigo-500"></i> (021) 12345678</li>
                        <li><i class="fas fa-map-marker-alt mr-2 text-indigo-500"></i> Indonesia</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 pt-8 text-center text-gray-500 text-sm">
                <p>&copy; 2025 Sistem Informasi Keuangan Kas. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth' });
                }
            });
        });

        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('nav');
            if (window.scrollY > 50) {
                navbar.classList.add('shadow-lg');
            } else {
                navbar.classList.remove('shadow-lg');
            }
        });
    </script>
</body>
</html><?php /**PATH C:\Users\LJ\kas-keuangan-app\resources\views/welcome.blade.php ENDPATH**/ ?>