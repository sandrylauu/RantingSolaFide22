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
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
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
    </style>
</head>
<body class="login-gradient min-h-screen">
    
    <div class="min-h-screen flex items-center justify-center px-4 py-12">
        <div class="max-w-5xl w-full grid grid-cols-1 md:grid-cols-2 bg-white rounded-2xl shadow-2xl overflow-hidden">
            
            <!-- Left Side - Info -->
            <div class="hidden md:block bg-gradient-to-br from-indigo-600 to-purple-700 p-8 text-white">
                <div class="flex flex-col justify-between h-full">
                    <div>
                        <div class="flex items-center space-x-2 mb-8">
                            <i class="fas fa-wallet text-2xl"></i>
                            <span class="font-bold text-xl">Sistem Kas</span>
                        </div>
                        <div class="floating mt-8">
                            <i class="fas fa-chart-line text-6xl mb-6 block"></i>
                            <h2 class="text-3xl font-bold mb-4">Selamat Datang Kembali!</h2>
                            <p class="text-indigo-200 mb-6">Kelola keuangan kas organisasi Anda dengan mudah, cepat, dan transparan.</p>
                        </div>
                    </div>
                    <div class="mt-8">
                        <div class="flex items-center space-x-3 text-sm text-indigo-200">
                            <i class="fas fa-check-circle"></i>
                            <span>Real-time Monitoring</span>
                        </div>
                        <div class="flex items-center space-x-3 text-sm text-indigo-200 mt-2">
                            <i class="fas fa-check-circle"></i>
                            <span>Laporan Lengkap PDF & Excel</span>
                        </div>
                        <div class="flex items-center space-x-3 text-sm text-indigo-200 mt-2">
                            <i class="fas fa-check-circle"></i>
                            <span>3 Level Akses User</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right Side - Form Login -->
            <div class="p-8 md:p-12">
                <div class="text-center md:text-left mb-8">
                    <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Masuk ke Akun</h1>
                    <p class="text-gray-500 mt-2">Silakan login dengan akun Anda</p>
                </div>
                
                <?php if($errors->any()): ?>
                    <div class="bg-red-50 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded-lg mb-6">
                        <ul class="list-disc list-inside text-sm">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if(session('status')): ?>
                    <div class="bg-green-50 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded-lg mb-6">
                        <?php echo e(session('status')); ?>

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
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none input-focus transition"
                               placeholder="masukkan email Anda">
                    </div>

                    <!-- Password -->
                    <div class="mb-5">
                        <label for="password" class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-lock mr-2 text-indigo-600"></i>
                            Password
                        </label>
                        <input type="password" name="password" id="password" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none input-focus transition"
                               placeholder="masukkan password">
                    </div>

                    <!-- Remember Me & Forgot Password -->
                    <div class="flex items-center justify-between mb-6">
                        <label class="flex items-center">
                            <input type="checkbox" name="remember" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                            <span class="ml-2 text-sm text-gray-600">Ingat saya</span>
                        </label>
                        <?php if(Route::has('password.request')): ?>
                            <a href="<?php echo e(route('password.request')); ?>" class="text-sm text-indigo-600 hover:text-indigo-800">
                                Lupa password?
                            </a>
                        <?php endif; ?>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-3 rounded-xl font-semibold hover:from-indigo-700 hover:to-purple-700 transition transform hover:scale-105 shadow-lg">
                        <i class="fas fa-sign-in-alt mr-2"></i>
                        Login
                    </button>
                </form>

                <!-- Divider -->
                <div class="relative my-6">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-300"></div>
                    </div>
                </div>
                <!-- Register Link -->
                <div class="text-center">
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
</html><?php /**PATH C:\Users\LJ\kas-keuangan-app\resources\views\auth\login.blade.php ENDPATH**/ ?>