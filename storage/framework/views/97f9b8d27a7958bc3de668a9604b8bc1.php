

<?php $__env->startSection('title', 'Kelola Kategori - Admin'); ?>
<?php $__env->startSection('active_categories', 'sidebar-active'); ?>

<?php $__env->startSection('content'); ?>
<div class="p-6">
    <div class="bg-white rounded-2xl shadow-lg p-6 max-w-4xl mx-auto">
        <div class="border-b border-gray-200 pb-4 mb-6 flex flex-col sm:flex-row sm:justify-between sm:items-start gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Kelola Kategori Transaksi</h1>
                <p class="text-gray-500 mt-1 text-sm">Kategori terhubung ke pos anggaran (I.3.01, II.7.01, dll) agar realisasi laporan anggaran otomatis terisi.</p>
            </div>
            <form method="POST" action="<?php echo e(route('admin.categories.sync')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 text-sm font-semibold whitespace-nowrap">
                    <i class="fas fa-sync-alt mr-1"></i> Sinkron dari Anggaran
                </button>
            </form>
        </div>

        <form method="POST" action="<?php echo e(route('admin.categories.store')); ?>" class="mb-8 bg-slate-50 rounded-xl p-4 border border-slate-200">
            <?php echo csrf_field(); ?>
            <h3 class="font-bold text-gray-700 mb-3">Tambah Kategori</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Pos Anggaran</label>
                    <select name="budget_item_code" class="w-full px-3 py-2 border rounded-lg text-sm" required>
                        <option value="">Pilih pos anggaran</option>
                        <?php $__currentLoopData = $budgetLines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $line): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($line->code); ?>"><?php echo e($line->code); ?> — <?php echo e($line->name); ?> (<?php echo e($line->type); ?>)</option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Nama tampilan</label>
                    <input type="text" name="name" placeholder="Contoh: Kolekta Ibadah" class="w-full px-3 py-2 border rounded-lg text-sm" required>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Tipe transaksi</label>
                    <select name="transaction_type" class="w-full px-3 py-2 border rounded-lg text-sm" required>
                        <option value="pemasukan">Pemasukan</option>
                        <option value="pengeluaran">Pengeluaran</option>
                    </select>
                </div>
            </div>
            <div class="mt-3 text-right">
                <button type="submit" class="bg-green-600 text-white px-5 py-2 rounded-lg hover:bg-green-700 text-sm font-semibold">
                    <i class="fas fa-plus mr-1"></i> Tambah
                </button>
            </div>
        </form>

        <?php if(session('success')): ?>
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded mb-4"><?php echo e(session('success')); ?></div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded mb-4"><?php echo e(session('error')); ?></div>
        <?php endif; ?>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-3 text-left">Kode Anggaran</th>
                        <th class="p-3 text-left">Nama</th>
                        <th class="p-3 text-center">Tipe</th>
                        <th class="p-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-3 font-mono text-xs text-indigo-700"><?php echo e($cat->budget_item_code ?? '—'); ?></td>
                        <td class="p-3"><?php echo e($cat->name); ?></td>
                        <td class="p-3 text-center">
                            <span class="px-2 py-1 rounded-full text-xs <?php echo e($cat->transaction_type === 'pemasukan' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'); ?>">
                                <?php echo e(ucfirst($cat->transaction_type ?? 'umum')); ?>

                            </span>
                        </td>
                        <td class="p-3 text-center">
                            <form method="POST" action="<?php echo e(route('admin.categories.destroy', $cat)); ?>" class="inline" onsubmit="return confirm('Yakin hapus?')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="text-red-600 hover:text-red-800"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="4" class="p-6 text-center text-gray-500">
                            Belum ada kategori. Klik <strong>Sinkron dari Anggaran</strong> untuk mengisi otomatis.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\LJ\kas-keuangan-app\resources\views/admin/categories/index.blade.php ENDPATH**/ ?>