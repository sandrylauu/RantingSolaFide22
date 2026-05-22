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
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.02);
        }
        .floating {
            animation: floating 3s ease-in-out infinite;
        }
        @keyframes floating {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
            100% { transform: translateY(0px); }
        }
        .wave-bg {
            background: linear-gradient(180deg, rgba(255,255,255,0) 0%, rgba(102,126,234,0.1) 100%);
        }
    </style>
</head>
<body class="bg-white">
    
    <!-- Navbar -->
    <nav class="fixed w-full bg-white/90 backdrop-blur-md shadow-sm z-50">
        <div class="container mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-wallet text-white text-xl"></i>
                    </div>
                    <span class="font-bold text-xl text-gray-800">Sistem Kas</span>
                </div>
                <div class="hidden md:flex space-x-8">
                    <a href="#home" class="text-gray-600 hover:text-indigo-600 transition">Home</a>
                    <a href="#features" class="text-gray-600 hover:text-indigo-600 transition">Fitur</a>
                    <a href="#roles" class="text-gray-600 hover:text-indigo-600 transition">Peran</a>
                    <a href="#contact" class="text-gray-600 hover:text-indigo-600 transition">Kontak</a>
                </div>
                <div class="space-x-3">
                    <?php if(Route::has('login')): ?>
                        <?php if(auth()->guard()->check()): ?>
                            <a href="<?php echo e(url('/dashboard')); ?>" class="px-5 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                                Dashboard
                            </a>
                        <?php else: ?>
                            <a href="<?php echo e(route('login')); ?>" class="px-5 py-2 text-gray-600 hover:text-indigo-600 transition">Login</a>
                            <?php if(Route::has('register')): ?>
                                <a href="<?php echo e(route('register')); ?>" class="px-5 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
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
    <section id="home" class="pt-32 pb-20 hero-gradient">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <div class="text-white">
                    <h1 class="text-5xl md:text-6xl font-bold leading-tight mb-6">
                        Kelola Keuangan Kas <br>
                        <span class="text-yellow-300">Lebih Mudah & Transparan</span>
                    </h1>
                    <p class="text-lg text-indigo-100 mb-8">
                        Sistem informasi keuangan kas yang membantu organisasi Anda mengelola pemasukan, pengeluaran, dan laporan keuangan secara real-time.
                    </p>
                    <div class="flex space-x-4">
                        <a href="<?php echo e(route('register')); ?>" class="px-8 py-3 bg-white text-indigo-600 rounded-lg font-semibold hover:bg-gray-100 transition shadow-lg">
                            Mulai Sekarang
                        </a>
                        <a href="#features" class="px-8 py-3 border-2 border-white text-white rounded-lg font-semibold hover:bg-white/10 transition">
                            Pelajari Lebih
                        </a>
                    </div>
                </div>
                <div class="floating">
                    <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-8">
                        <i class="fas fa-chart-line text-7xl text-white mb-4 block text-center"></i>
                        <p class="text-white text-center text-lg">Real-time Monitoring</p>
                        <p class="text-indigo-200 text-center text-sm mt-2">Pantau keuangan organisasi kapan saja</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-20 bg-gray-50">
        <div class="container mx-auto px-6">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Fitur Unggulan</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Semua fitur dirancang untuk memudahkan pengelolaan keuangan kas organisasi Anda</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white rounded-2xl p-8 shadow-lg card-hover text-center">
                    <div class="w-16 h-16 bg-indigo-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-chart-line text-2xl text-indigo-600"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Dashboard Real-time</h3>
                    <p class="text-gray-600">Pantau pemasukan, pengeluaran, dan saldo kas secara实时</p>
                </div>
                <div class="bg-white rounded-2xl p-8 shadow-lg card-hover text-center">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-file-alt text-2xl text-green-600"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Laporan Lengkap</h3>
                    <p class="text-gray-600">Generate laporan keuangan dalam format PDF & Excel</p>
                </div>
                <div class="bg-white rounded-2xl p-8 shadow-lg card-hover text-center">
                    <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-users text-2xl text-purple-600"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Multi Role User</h3>
                    <p class="text-gray-600">3 level akses: Ketua, Bendahara, dan Anggota</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Roles Section -->
    <section id="roles" class="py-20">
        <div class="container mx-auto px-6">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">3 Peran Pengguna</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Setiap peran memiliki akses dan fungsi yang berbeda sesuai kebutuhan</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Superadmin Card -->
                <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-2xl p-8 text-white shadow-xl card-hover">
                    <i class="fas fa-crown text-4xl mb-4 block"></i>
                    <h3 class="text-2xl font-bold mb-2">Superadmin</h3>
                    <p class="text-red-100 mb-4">Ketua Organisasi</p>
                    <ul class="space-y-2 text-sm">
                        <li><i class="fas fa-check-circle mr-2"></i> Validasi Pengajuan</li>
                        <li><i class="fas fa-check-circle mr-2"></i> Arsip Keuangan</li>
                        <li><i class="fas fa-check-circle mr-2"></i> Ringkasan Keuangan</li>
                        <li><i class="fas fa-check-circle mr-2"></i> Laporan Anggaran</li>
                    </ul>
                </div>
                <!-- Admin Card -->
                <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl p-8 text-white shadow-xl card-hover">
                    <i class="fas fa-user-tie text-4xl mb-4 block"></i>
                    <h3 class="text-2xl font-bold mb-2">Admin</h3>
                    <p class="text-blue-100 mb-4">Bendahara</p>
                    <ul class="space-y-2 text-sm">
                        <li><i class="fas fa-check-circle mr-2"></i> Kelola Transaksi</li>
                        <li><i class="fas fa-check-circle mr-2"></i> Kelola Kategori</li>
                        <li><i class="fas fa-check-circle mr-2"></i> Laporan Keuangan</li>
                        <li><i class="fas fa-check-circle mr-2"></i> Laporan Anggaran</li>
                        <li><i class="fas fa-check-circle mr-2"></i> Arsip Keuangan</li>
                    </ul>
                </div>
                <!-- User Card -->
                <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-2xl p-8 text-white shadow-xl card-hover">
                    <i class="fas fa-users text-4xl mb-4 block"></i>
                    <h3 class="text-2xl font-bold mb-2">User</h3>
                    <p class="text-green-100 mb-4">Anggota Biasa</p>
                    <ul class="space-y-2 text-sm">
                        <li><i class="fas fa-check-circle mr-2"></i> Info Kas</li>
                        <li><i class="fas fa-check-circle mr-2"></i> Laporan Keuangan</li>
                        <li><i class="fas fa-check-circle mr-2"></i> Pantau Saldo</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-16 bg-indigo-900 text-white">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 text-center">
                <div>
                    <i class="fas fa-chart-line text-4xl mb-3 text-yellow-400"></i>
                    <h3 class="text-3xl font-bold">Real-time</h3>
                    <p class="text-indigo-300 mt-1">Update Data</p>
                </div>
                <div>
                    <i class="fas fa-lock text-4xl mb-3 text-yellow-400"></i>
                    <h3 class="text-3xl font-bold">Aman</h3>
                    <p class="text-indigo-300 mt-1">Keamanan Data</p>
                </div>
                <div>
                    <i class="fas fa-chart-simple text-4xl mb-3 text-yellow-400"></i>
                    <h3 class="text-3xl font-bold">Lengkap</h3>
                    <p class="text-indigo-300 mt-1">Fitur Laporan</p>
                </div>
                <div>
                    <i class="fas fa-headset text-4xl mb-3 text-yellow-400"></i>
                    <h3 class="text-3xl font-bold">Support 24/7</h3>
                    <p class="text-indigo-300 mt-1">Customer Service</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-gradient-to-r from-indigo-600 to-purple-600">
        <div class="container mx-auto px-6 text-center">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Siap Mengelola Keuangan Kas?</h2>
            <p class="text-indigo-100 mb-8 max-w-2xl mx-auto">Daftar sekarang dan rasakan kemudahan mengelola keuangan organisasi Anda</p>
            <a href="<?php echo e(route('register')); ?>" class="inline-block px-8 py-3 bg-white text-indigo-600 rounded-lg font-semibold hover:bg-gray-100 transition shadow-lg">
                Daftar Sekarang
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <i class="fas fa-wallet text-2xl text-indigo-400"></i>
                        <span class="font-bold text-xl">Sistem Kas</span>
                    </div>
                    <p class="text-gray-400 text-sm">Mudah, Cepat, dan Transparan</p>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Menu</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#home" class="hover:text-white transition">Home</a></li>
                        <li><a href="#features" class="hover:text-white transition">Fitur</a></li>
                        <li><a href="#roles" class="hover:text-white transition">Peran</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Kontak</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><i class="fas fa-envelope mr-2"></i> info@sistemkas.com</li>
                        <li><i class="fas fa-phone mr-2"></i> (021) 12345678</li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Ikuti Kami</h4>
                    <div class="flex space-x-4">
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
    </script>
</body>
</html><?php /**PATH C:\Users\LJ\kas-keuangan-app\resources\views\welcome.blade.php ENDPATH**/ ?>