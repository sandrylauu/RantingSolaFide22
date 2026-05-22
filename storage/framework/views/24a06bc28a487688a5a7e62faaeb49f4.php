<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Kas Keuangan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        .login-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-5px);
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
        .input-focus:focus {
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.2);
            border-color: #667eea;
            outline: none;
        }
        .blob {
            position: absolute;
            filter: blur(60px);
            z-index: 0;
            opacity: 0.3;
        }
    </style>
</head>
<body class="login-gradient min-h-screen relative overflow-hidden">
    
    <!-- Decorative blobs -->
    <div class="blob bg-purple-400 w-96 h-96 rounded-full top-0 left-0"></div>
    <div class="blob bg-indigo-400 w-80 h-80 rounded-full bottom-0 right-0"></div>
    
    <div class="min-h-screen flex items-center justify-center px-4 py-12 relative z-10">
        <div class="max-w-5xl w-full grid grid-cols-1 md:grid-cols-2 bg-white rounded-3xl shadow-2xl overflow-hidden">
            
            <!-- Left Side - Info -->
            <div class="hidden md:block bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 p-8 text-white relative overflow-hidden">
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
                        <div class="mt-12">
                            <h2 class="text-3xl font-bold mb-4">Selamat Datang Kembali!</h2>
                            <p class="text-indigo-100 mb-6 leading-relaxed">Kelola keuangan kas organisasi Anda dengan mudah, cepat, dan transparan.</p>
                        </div>
                    </div>
                    
                    <div class="space-y-4">
                        <div class="flex items-center space-x-3 p-3 bg-white/10 rounded-xl backdrop-blur-sm">
                            <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center">
                                <i class="fas fa-check text-sm"></i>
                            </div>
                            <span class="text-sm">Real-time Monitoring</span>
                        </div>
                        <div class="flex items-center space-x-3 p-3 bg-white/10 rounded-xl backdrop-blur-sm">
                            <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center">
                                <i class="fas fa-check text-sm"></i>
                            </div>
                            <span class="text-sm">Laporan Lengkap PDF & Excel</span>
                        </div>
                        <div class="flex items-center space-x-3 p-3 bg-white/10 rounded-xl backdrop-blur-sm">
                            <div class="w-8 h-8 bg-purple-500 rounded-full flex items-center justify-center">
                                <i class="fas fa-check text-sm"></i>
                            </div>
                            <span class="text-sm">3 Level Akses User</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right Side - Form Login -->
            <div class="p-8 md:p-12 bg-white">
                <div class="text-center md:text-left mb-8">
                    <div class="md:hidden flex items-center justify-center mb-6">
                        <div class="w-12 h-12 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-wallet text-white text-xl"></i>
                        </div>
                    </div>
                    <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Masuk ke Akun</h1>
                    <p class="text-gray-500 mt-2">Silakan login dengan akun Anda untuk melanjutkan</p>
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

                <?php if(session('status')): ?>
                    <div class="bg-green-50 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded-lg mb-6 flex items-start">
                        <i class="fas fa-check-circle mt-0.5 mr-3"></i>
                        <span class="text-sm"><?php echo e(session('status')); ?></span>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?php echo e(route('login')); ?>">
                    <?php echo csrf_field(); ?>

                    <!-- Email -->
                    <div class="mb-5">
                        <label for="email" class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-envelope mr-2 text-indigo-600"></i>
                            Email Address
                        </label>
                        <input type="email" name="email" id="email" value="<?php echo e(old('email')); ?>" required autofocus
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none input-focus transition bg-gray-50 focus:bg-white"
                               placeholder="masukkan email Anda">
                    </div>

                    <!-- Password -->
                    <div class="mb-5">
                        <label for="password" class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-lock mr-2 text-indigo-600"></i>
                            Password
                        </label>
                        <input type="password" name="password" id="password" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none input-focus transition bg-gray-50 focus:bg-white"
                               placeholder="masukkan password">
                    </div>

                    <!-- Remember Me & Forgot Password -->
                    <div class="flex items-center justify-between mb-6">
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" name="remember" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                            <span class="ml-2 text-sm text-gray-600">Ingat saya</span>
                        </label>
                        <?php if(Route::has('password.request')): ?>
                            <a href="<?php echo e(route('password.request')); ?>" class="text-sm text-indigo-600 hover:text-indigo-800 font-medium">
                                Lupa password?
                            </a>
                        <?php endif; ?>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 text-white py-3 rounded-xl font-semibold hover:from-indigo-700 hover:via-purple-700 hover:to-pink-700 transition transform hover:scale-105 shadow-lg">
                        <i class="fas fa-sign-in-alt mr-2"></i>
                        Login
                    </button>
                </form>

                <!-- Divider -->
                <div class="relative my-8">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-200"></div>
                    </div>
                    <div class="relative flex justify-center">
                        <span class="px-4 bg-white text-gray-400 text-sm">atau lanjutkan dengan</span>
                    </div>
                </div>

                <!-- Social Login (Demo) -->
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

                <!-- Register Link -->
                <div class="text-center mt-8">
                    <p class="text-gray-600">
                        Belum punya akun?
                        <a href="<?php echo e(route('register')); ?>" class="text-indigo-600 font-semibold hover:text-indigo-800">
                            Daftar Sekarang
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>

</body>
</html><?php /**PATH C:\Users\LJ\kas-keuangan-app\resources\views/auth/login.blade.php ENDPATH**/ ?>