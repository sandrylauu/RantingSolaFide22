<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Sistem Kas Keuangan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        .register-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .input-focus:focus {
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.2);
            border-color: #667eea;
            outline: none;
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
            filter: blur(60px);
            z-index: 0;
            opacity: 0.3;
        }
    </style>
</head>
<body class="register-gradient min-h-screen relative overflow-hidden">
    
    <!-- Decorative blobs -->
    <div class="blob bg-purple-400 w-96 h-96 rounded-full top-0 left-0"></div>
    <div class="blob bg-green-400 w-80 h-80 rounded-full bottom-0 right-0"></div>
    
    <div class="min-h-screen flex items-center justify-center px-4 py-8 relative z-10">
        <div class="max-w-5xl w-full grid grid-cols-1 md:grid-cols-2 bg-white rounded-3xl shadow-2xl overflow-hidden">
            
            <!-- Left Side - Info -->
            <div class="hidden md:block bg-gradient-to-br from-green-500 via-teal-500 to-emerald-600 p-8 text-white relative overflow-hidden">
                <!-- Animated circles -->
                <div class="absolute top-10 right-10 w-20 h-20 bg-white/10 rounded-full floating" style="animation-delay: 0.5s;"></div>
                <div class="absolute bottom-20 left-10 w-16 h-16 bg-white/10 rounded-full floating" style="animation-delay: 1.5s;"></div>
                
                <div class="flex flex-col justify-between h-full relative z-10">
                    <div>
                        <div class="flex items-center space-x-2 mb-8">
                            <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm">
                                <i class="fas fa-wallet text-xl"></i>
                            </div>
                            <span class="font-bold text-xl">Sistem Kas</span>
                        </div>
                        <div class="mt-8">
                            <h2 class="text-3xl font-bold mb-4">Bergabung Sekarang!</h2>
                            <p class="text-green-100 mb-6 leading-relaxed">Mulai kelola keuangan kas organisasi Anda dengan sistem yang modern dan terpercaya.</p>
                        </div>
                    </div>
                    
                    <div class="space-y-4">
                        <div class="flex items-center space-x-3 p-3 bg-white/10 rounded-xl backdrop-blur-sm">
                            <div class="w-8 h-8 bg-white/30 rounded-full flex items-center justify-center">
                                <i class="fas fa-check text-sm"></i>
                            </div>
                            <span class="text-sm">Gratis Selamanya</span>
                        </div>
                        <div class="flex items-center space-x-3 p-3 bg-white/10 rounded-xl backdrop-blur-sm">
                            <div class="w-8 h-8 bg-white/30 rounded-full flex items-center justify-center">
                                <i class="fas fa-check text-sm"></i>
                            </div>
                            <span class="text-sm">Tanpa Kartu Kredit</span>
                        </div>
                        <div class="flex items-center space-x-3 p-3 bg-white/10 rounded-xl backdrop-blur-sm">
                            <div class="w-8 h-8 bg-white/30 rounded-full flex items-center justify-center">
                                <i class="fas fa-check text-sm"></i>
                            </div>
                            <span class="text-sm">Akses Penuh Semua Fitur</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right Side - Form Register -->
            <div class="p-8 md:p-12 bg-white">
                <div class="text-center md:text-left mb-8">
                    <div class="md:hidden flex items-center justify-center mb-6">
                        <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-teal-600 rounded-xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-user-plus text-white text-xl"></i>
                        </div>
                    </div>
                    <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Daftar Akun Baru</h1>
                    <p class="text-gray-500 mt-2">Lengkapi form di bawah untuk membuat akun</p>
                </div>
                
                <?php if($errors->any()): ?>
                    <div class="bg-red-50 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded-lg mb-6 flex items-start">
                        <i class="fas fa-exclamation-circle mt-0.5 mr-3"></i>
                        <ul class="list-disc list-inside text-sm">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?php echo e(route('register')); ?>">
                    <?php echo csrf_field(); ?>

                    <!-- Name -->
                    <div class="mb-4">
                        <label for="name" class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-user mr-2 text-green-600"></i>
                            Nama Lengkap
                        </label>
                        <input type="text" name="name" id="name" value="<?php echo e(old('name')); ?>" required autofocus
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none input-focus transition bg-gray-50 focus:bg-white"
                            placeholder="Masukkan nama lengkap Anda">
                    </div>

                    <!-- Email -->
                    <div class="mb-4">
                        <label for="email" class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-envelope mr-2 text-green-600"></i>
                            Email Address
                        </label>
                        <input type="email" name="email" id="email" value="<?php echo e(old('email')); ?>" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none input-focus transition bg-gray-50 focus:bg-white"
                            placeholder="masukkan email Anda">
                    </div>

                    <!-- Password -->
                    <div class="mb-4">
                        <label for="password" class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-lock mr-2 text-green-600"></i>
                            Password
                        </label>
                        <input type="password" name="password" id="password" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none input-focus transition bg-gray-50 focus:bg-white"
                            placeholder="Buat password minimal 8 karakter">
                    </div>

                    <!-- Confirm Password -->
                    <div class="mb-6">
                        <label for="password_confirmation" class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-check-circle mr-2 text-green-600"></i>
                            Konfirmasi Password
                        </label>
                        <input type="password" name="password_confirmation" id="password_confirmation" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none input-focus transition bg-gray-50 focus:bg-white"
                            placeholder="Ulangi password Anda">
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full bg-gradient-to-r from-green-500 via-teal-500 to-emerald-600 text-white py-3 rounded-xl font-semibold hover:from-green-600 hover:via-teal-600 hover:to-emerald-700 transition transform hover:scale-105 shadow-lg">
                        <i class="fas fa-user-plus mr-2"></i>
                        Daftar Sekarang
                    </button>
                </form>

                <!-- Divider -->
                <div class="relative my-8">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-200"></div>
                    </div>
                    <div class="relative flex justify-center">
                        <span class="px-4 bg-white text-gray-400 text-sm">atau daftar dengan</span>
                    </div>
                </div>

                <!-- Social Register -->
                <div class="grid grid-cols-2 gap-4">
                    <button class="flex items-center justify-center gap-2 px-4 py-3 border border-gray-200 rounded-xl hover:bg-gray-50 hover:border-gray-300 transition">
                        <i class="fab fa-google text-red-500"></i>
                        <span class="text-sm font-medium text-gray-700">Google</span>
                    </button>
                    <button class="flex items-center justify-center gap-2 px-4 py-3 border border-gray-200 rounded-xl hover:bg-gray-50 hover:border-gray-300 transition">
                        <i class="fab fa-github text-gray-800"></i>
                        <span class="text-sm font-medium text-gray-700">GitHub</span>
                    </button>
                </div>

                <!-- Login Link -->
                <div class="text-center mt-8">
                    <p class="text-gray-600">
                        Sudah punya akun?
                        <a href="<?php echo e(route('login')); ?>" class="text-green-600 font-semibold hover:text-green-800">
                            Login Sekarang
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>

</body>
</html><?php /**PATH C:\Users\LJ\kas-keuangan-app\resources\views/auth/register.blade.php ENDPATH**/ ?>