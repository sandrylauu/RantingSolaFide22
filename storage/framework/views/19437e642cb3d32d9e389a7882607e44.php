<?php $__env->startSection('title', 'Input Batch Transaksi - Admin'); ?>
<?php $__env->startSection('active_transactions_batch', 'sidebar-active'); ?>

<?php $__env->startSection('content'); ?>
<div class="p-6">
    <div class="bg-white rounded-2xl shadow-lg p-6 max-w-4xl mx-auto">
        <div class="border-b border-gray-200 pb-4 mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Input Batch Transaksi</h1>
            <p class="text-gray-500 mt-1">Unggah banyak transaksi sekaligus via Excel. Semua transaksi masuk status <strong>Pending</strong> menunggu validasi superadmin.</p>
        </div>

        <?php if(session('success')): ?>
            <div class="mb-4 rounded-xl bg-green-50 border border-green-200 p-4 text-green-700"><?php echo e(session('success')); ?></div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="mb-4 rounded-xl bg-red-50 border border-red-200 p-4 text-red-700"><?php echo e(session('error')); ?></div>
        <?php endif; ?>
        <?php if(session('warning')): ?>
            <div class="mb-4 rounded-xl bg-yellow-50 border border-yellow-200 p-4 text-yellow-700"><?php echo e(session('warning')); ?></div>
        <?php endif; ?>
        <?php if(session('import_errors')): ?>
            <div class="mb-4 rounded-xl bg-yellow-50 border border-yellow-200 p-4 text-yellow-800">
                <p class="font-semibold mb-2">Detail error per baris:</p>
                <ul class="list-disc list-inside text-sm max-h-48 overflow-y-auto">
                    <?php $__currentLoopData = session('import_errors'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <div class="bg-blue-50 border border-blue-200 rounded-xl p-5">
                <h3 class="font-bold text-blue-900 mb-2"><i class="fas fa-file-excel mr-2"></i>Format Excel</h3>
                <p class="text-sm text-blue-800 mb-3">Kolom wajib (baris pertama = header):</p>
                <ul class="text-sm text-blue-900 space-y-1 font-mono">
                    <li><strong>URAIAN</strong> — deskripsi transaksi</li>
                    <li><strong>KODE_KATEGORI</strong> — contoh: I.3.01, II.7.01</li>
                    <li><strong>TIPE</strong> — Pemasukan / Pengeluaran</li>
                    <li><strong>NOMINAL</strong> — angka (min. 1000)</li>
                    <li><strong>TRANSACTION_DATE</strong> — yyyy-mm-dd</li>
                </ul>
                <a href="<?php echo e(route('admin.transactions.batch.template')); ?>" class="inline-flex items-center gap-2 mt-4 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 text-sm font-semibold">
                    <i class="fas fa-download"></i> Unduh Template Excel
                </a>
            </div>

            <div class="bg-slate-50 border border-slate-200 rounded-xl p-5">
                <h3 class="font-bold text-slate-800 mb-2"><i class="fas fa-tags mr-2"></i>Kode Kategori</h3>
                <p class="text-sm text-slate-600 mb-3">Gunakan kode dari daftar di bawah. Belum lengkap? <a href="<?php echo e(route('admin.categories.index')); ?>" class="text-blue-600 font-semibold underline">Sinkron kategori</a> dulu.</p>
                <div class="max-h-40 overflow-y-auto text-xs space-y-1">
                    <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="flex justify-between gap-2 border-b border-slate-200 py-1">
                            <span class="font-mono text-indigo-700"><?php echo e($cat->budget_item_code); ?></span>
                            <span class="text-slate-600 truncate"><?php echo e($cat->name); ?></span>
                            <span class="<?php echo e($cat->transaction_type === 'pemasukan' ? 'text-green-600' : 'text-red-600'); ?> shrink-0"><?php echo e(ucfirst($cat->transaction_type)); ?></span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="text-amber-700">Belum ada kategori. Klik Sinkron dari Anggaran di menu Kategori.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <form method="POST" action="<?php echo e(route('admin.transactions.batch.store')); ?>" enctype="multipart/form-data" class="border-t border-gray-200 pt-6">
            <?php echo csrf_field(); ?>
            <label class="block text-gray-700 font-semibold mb-2">File Excel Transaksi</label>
            <input type="file" name="file" accept=".xlsx,.xls,.csv" class="w-full border rounded-lg p-3" required>
            <p class="text-xs text-gray-500 mt-2">Format: .xlsx, .xls, atau .csv (maks. 10 MB)</p>

            <div class="mt-6 flex justify-end gap-3">
                <a href="<?php echo e(route('admin.transactions.index')); ?>" class="px-6 py-2 bg-gray-400 text-white rounded-lg hover:bg-gray-500 transition">Batal</a>
                <button type="submit" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-semibold">
                    <i class="fas fa-upload mr-1"></i> Import Transaksi
                </button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\LJ\kas-keuangan-app\resources\views/admin/transactions/batch.blade.php ENDPATH**/ ?>