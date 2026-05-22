

<?php $__env->startSection('title', 'Validasi Pengajuan - Superadmin'); ?>
<?php $__env->startSection('active_pengajuan', 'sidebar-active'); ?>

<?php $__env->startSection('content'); ?>
<div class="p-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Validasi Transaksi Kas</h1>
            <p class="text-gray-500 mt-1">Setujui atau tolak transaksi pemasukan/pengeluaran yang diajukan bendahara</p>
        </div>
        <div class="bg-yellow-50 border border-yellow-200 rounded-2xl px-5 py-3 flex items-center gap-3 shadow-md">
            <div class="bg-yellow-500 text-white rounded-full w-10 h-10 flex items-center justify-center shadow-md">
                <i class="fas fa-clock"></i>
            </div>
            <div>
                <p class="text-xs font-bold text-yellow-600 uppercase">Menunggu Review</p>
                <p class="text-lg font-bold text-yellow-800"><?php echo e($transactions->count()); ?> Pengajuan</p>
            </div>
        </div>
    </div>

    <!-- Transaction List -->
    <div class="bg-white rounded-2xl shadow-lg p-6">
        <div class="flex items-center gap-2 mb-6">
            <div class="w-1.5 h-5 bg-red-600 rounded-full"></div>
            <h2 class="text-lg font-bold text-gray-800">Daftar Antrean Berkas</h2>
        </div>

        <div class="space-y-4">
            <?php $__empty_1 = true; $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="border border-gray-200 rounded-xl p-5 hover:shadow-md transition-all duration-300 relative overflow-hidden group">
                <div class="absolute left-0 top-0 bottom-0 w-1 <?php echo e($trx->type == 'pemasukan' ? 'bg-green-500' : 'bg-red-500'); ?>"></div>
                
                <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-5 pl-3">
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 mb-3 flex-wrap">
                            <span class="px-3 py-1 text-xs font-semibold rounded-full uppercase <?php echo e($trx->type == 'pemasukan' ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-700'); ?>">
                                <?php echo e($trx->type); ?>

                            </span>
                            <span class="text-xs text-gray-500 bg-gray-50 px-2 py-1 rounded-lg flex items-center gap-1">
                                <i class="far fa-user text-gray-400"></i> <?php echo e($trx->user->name); ?>

                            </span>
                        </div>

                        <h3 class="text-lg font-bold text-gray-800 group-hover:text-red-600 transition-colors duration-200">
                            <?php echo e($trx->description); ?>

                        </h3>
                        
                        <div class="flex flex-wrap gap-x-4 gap-y-2 mt-3 text-sm text-gray-500">
                            <span class="flex items-center gap-1">
                                <i class="far fa-calendar-alt text-gray-400"></i> 
                                <?php echo e(\Carbon\Carbon::parse($trx->transaction_date)->format('d M Y')); ?>

                            </span>
                            <span class="flex items-center gap-1 bg-gray-50 px-2 py-0.5 rounded text-gray-500">
                                <i class="fas fa-tags text-gray-400 text-xs"></i> 
                                <?php echo e($trx->category->name ?? 'Tanpa Kategori'); ?>

                            </span>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-5 w-full lg:w-auto justify-between lg:justify-end border-t lg:border-t-0 border-gray-100 pt-4 lg:pt-0 shrink-0">
                        <div class="text-left sm:text-right bg-gray-50 p-3 rounded-xl border border-gray-100 min-w-[160px]">
                            <p class="text-xs font-semibold text-gray-400 uppercase mb-1">Nominal Nilai</p>
                            <p class="text-xl font-bold <?php echo e($trx->type == 'pemasukan' ? 'text-green-600' : 'text-red-600'); ?>">
                                Rp <?php echo e(number_format($trx->amount, 0, ',', '.')); ?>

                            </p>
                        </div>
                        
                        <div class="flex items-center gap-2 w-full sm:w-auto">
                            <form method="POST" action="<?php echo e(route('superadmin.reject', $trx)); ?>" class="flex-1 sm:flex-none">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="w-full sm:w-auto bg-white hover:bg-red-50 text-red-600 border border-gray-200 px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-200 flex items-center justify-center gap-2">
                                    <i class="fas fa-times text-xs"></i> TOLAK
                                </button>
                            </form>

                            <form method="POST" action="<?php echo e(route('superadmin.approve', $trx)); ?>" class="flex-1 sm:flex-none">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="w-full sm:w-auto bg-red-600 hover:bg-red-700 text-white px-5 py-2 rounded-lg text-sm font-semibold transition-all duration-200 flex items-center justify-center gap-2 shadow-md">
                                    <i class="fas fa-check text-xs"></i> SETUJUI
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="bg-white rounded-2xl border border-gray-200 py-16 px-4 text-center">
                <div class="bg-gray-50 text-gray-400 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-inbox text-2xl"></i>
                </div>
                <h3 class="font-bold text-gray-700 text-lg">Tidak Ada Pengajuan</h3>
                <p class="text-gray-500 text-sm mt-1">Saat ini tidak ada pengajuan transaksi yang menunggu validasi.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.superadmin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\LJ\kas-keuangan-app\resources\views/superadmin/pengajuan.blade.php ENDPATH**/ ?>