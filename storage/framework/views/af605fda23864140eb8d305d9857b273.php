

<?php $__env->startSection('title', 'Validasi Pengajuan - Superadmin'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    
    <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Validasi Pengajuan Arsip 📑</h1>
            <p class="text-xs font-semibold text-gray-400 mt-1">Daftar arsip transaksi yang diajukan admin dan perlu disetujui superadmin.</p>
        </div>
        
        <div class="self-start sm:self-auto bg-amber-50/60 border border-amber-200/60 px-5 py-3 rounded-2xl flex items-center gap-3 shadow-sm">
            <div class="bg-amber-500 text-white rounded-xl w-8 h-8 flex items-center justify-center text-xs shadow-md shadow-amber-500/20">
                <i class="fas fa-clock"></i>
            </div>
            <div>
                <p class="text-[9px] font-black text-amber-500 uppercase tracking-wider leading-none">Menunggu Review</p>
                <p class="text-base font-black text-amber-900 mt-1"><?php echo e($transactions->count()); ?> Pengajuan</p>
            </div>
        </div>
    </div>

    <div class="flex items-center gap-2">
        <div class="w-1.5 h-5 bg-red-600 rounded-full"></div>
        <h2 class="text-sm font-black text-slate-800 tracking-wider uppercase">Daftar Antrean Berkas</h2>
    </div>

    <div class="w-full">
        <?php $__empty_1 = true; $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="bg-white rounded-3xl border border-gray-100/80 shadow-sm hover:shadow-md transition-all duration-300 relative overflow-hidden group p-6 mb-4">
            <div class="absolute top-0 left-0 w-2 h-full <?php echo e($trx->type == 'pemasukan' ? 'bg-emerald-500' : 'bg-red-500'); ?>"></div>
            
            <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6 pl-2">
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2.5 mb-2.5 flex-wrap">
                        <span class="px-3 py-1 text-[10px] font-black rounded-full uppercase tracking-wider <?php echo e($trx->type == 'pemasukan' ? 'bg-emerald-50 text-emerald-700 border border-emerald-100' : 'bg-red-50 text-red-700 border border-red-100'); ?>">
                            <?php echo e($trx->type); ?>

                        </span>
                        <span class="text-xs font-bold text-slate-500 bg-slate-50 px-2.5 py-1 rounded-lg border border-slate-100 flex items-center gap-1.5">
                            <i class="far fa-user text-slate-400 text-[11px]"></i> <?php echo e($trx->user->name); ?>

                        </span>
                    </div>

                    <h2 class="text-lg font-black text-slate-800 tracking-tight group-hover:text-red-600 transition-colors duration-200 truncate">
                        <?php echo e($trx->description); ?>

                    </h2>
                    
                    <div class="flex flex-wrap gap-x-5 gap-y-1.5 mt-3 text-xs font-bold text-gray-400">
                        <span class="flex items-center gap-1.5">
                            <i class="far fa-calendar-alt text-slate-400"></i> 
                            <?php echo e(\Carbon\Carbon::parse($trx->transaction_date)->format('d M Y')); ?>

                        </span>
                        <span class="flex items-center gap-1.5 bg-slate-50 px-2 py-0.5 rounded text-slate-500 border border-gray-100">
                            <i class="fas fa-tags text-slate-400 text-[10px]"></i> 
                            <?php echo e($trx->category->name ?? 'Tanpa Kategori'); ?>

                        </span>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6 w-full lg:w-auto justify-between lg:justify-end border-t lg:border-t-0 border-gray-50 pt-4 lg:pt-0 shrink-0">
                    <div class="text-left sm:text-right bg-slate-50/50 p-3 rounded-2xl border border-slate-100/50 min-w-[160px]">
                        <p class="text-[9px] font-black text-gray-400 uppercase tracking-wider leading-none mb-1">Nominal Nilai</p>
                        <p class="text-xl font-black tracking-tight <?php echo e($trx->type == 'pemasukan' ? 'text-emerald-600' : 'text-red-600'); ?>">
                            Rp <?php echo e(number_format($trx->amount, 0, ',', '.')); ?>

                        </p>
                    </div>
                    
                    <div class="flex items-center gap-2.5 w-full sm:w-auto">
                        <form method="POST" action="<?php echo e(route('superadmin.reject', $trx)); ?>" class="flex-1 sm:flex-none">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="w-full sm:w-auto bg-white hover:bg-red-50 text-red-600 border border-gray-200/80 hover:border-red-200 px-4 py-3 rounded-2xl text-xs font-black tracking-wider transition-all duration-200 flex items-center justify-center gap-1.5 shadow-sm">
                                <i class="fas fa-times text-[11px]"></i> TOLAK
                            </button>
                        </form>

                        <form method="POST" action="<?php echo e(route('superadmin.approve', $trx)); ?>" class="flex-1 sm:flex-none">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="w-full sm:w-auto bg-red-600 hover:bg-red-700 text-white px-5 py-3 rounded-2xl text-xs font-black tracking-wider transition-all duration-200 flex items-center justify-center gap-1.5 shadow-md shadow-red-600/20">
                                <i class="fas fa-check text-[11px]"></i> SETUJUI
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm py-24 px-4 text-center w-full">
            <div class="bg-slate-50 text-slate-400 rounded-2xl w-16 h-16 flex items-center justify-center mx-auto mb-5 border border-gray-100 shadow-inner">
                <i class="fas fa-inbox text-2xl text-slate-300"></i>
            </div>
            <h3 class="font-black text-slate-700 text-lg tracking-tight">Antrean Bersih</h3>
            <p class="text-gray-400 text-xs font-medium mt-1">Semua berkas pengajuan anggaran udah lu eksekusi.</p>
        </div>
        <?php endif; ?>
    </div>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.superadmin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\LJ\kas-keuangan-app\resources\views\superadmin\pengajuan.blade.php ENDPATH**/ ?>