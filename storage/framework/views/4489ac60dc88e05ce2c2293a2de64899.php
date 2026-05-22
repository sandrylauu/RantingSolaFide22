

<?php $__env->startSection('title', 'Info Kas - Anggota'); ?>
<?php $__env->startSection('active_info', 'sidebar-active'); ?>

<?php $__env->startSection('content'); ?>
<div class="p-6">
    <div class="bg-white rounded-2xl shadow-lg p-6">
        <div class="border-b border-gray-200 pb-4 mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Informasi Kas</h1>
            <p class="text-gray-500 mt-1">Informasi lengkap keuangan kas organisasi</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-xl p-6 text-white">
                <i class="fas fa-arrow-up text-3xl mb-2 block"></i>
                <p class="text-sm opacity-90">Total Pemasukan</p>
                <p class="text-2xl font-bold mt-1">Rp <?php echo e(number_format($totalPemasukan, 0, ',', '.')); ?></p>
            </div>
            <div class="bg-gradient-to-r from-red-500 to-red-600 rounded-xl p-6 text-white">
                <i class="fas fa-arrow-down text-3xl mb-2 block"></i>
                <p class="text-sm opacity-90">Total Pengeluaran</p>
                <p class="text-2xl font-bold mt-1">Rp <?php echo e(number_format($totalPengeluaran, 0, ',', '.')); ?></p>
            </div>
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl p-6 text-white">
                <i class="fas fa-wallet text-3xl mb-2 block"></i>
                <p class="text-sm opacity-90">Saldo Kas</p>
                <p class="text-2xl font-bold mt-1">Rp <?php echo e(number_format($saldo, 0, ',', '.')); ?></p>
            </div>
        </div>

        <div class="mt-6">
            <a href="<?php echo e(route('user.dashboard')); ?>" class="text-green-600 hover:text-green-800">
                <i class="fas fa-arrow-left mr-1"></i>Kembali ke Dashboard
            </a>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.user', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\LJ\kas-keuangan-app\resources\views\user\info_kas.blade.php ENDPATH**/ ?>