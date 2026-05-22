

<?php $__env->startSection('title', 'Kelola Transaksi - Admin'); ?>
<?php $__env->startSection('active_transactions', 'sidebar-active'); ?>

<?php $__env->startSection('content'); ?>
<div class="p-6">
    <div class="bg-white rounded-2xl shadow-lg p-6">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Kelola Transaksi</h1>
                <p class="text-gray-500 mt-1">Tambah, edit, atau hapus transaksi keuangan</p>
            </div>
            <a href="<?php echo e(route('admin.transactions.create')); ?>" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition flex items-center space-x-2">
                <i class="fas fa-plus"></i>
                <span>Tambah Transaksi</span>
            </a>
        </div>

        <?php if(session('success')): ?>
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded mb-6">
                <i class="fas fa-check-circle mr-2"></i>
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-100">
                    <tr class="border-b">
                        <th class="p-3 text-left">No</th>
                        <th class="p-3 text-left">Tanggal</th>
                        <th class="p-3 text-left">Deskripsi</th>
                        <th class="p-3 text-left">Kategori</th>
                        <th class="p-3 text-right">Jumlah</th>
                        <th class="p-3 text-center">Tipe</th>
                        <th class="p-3 text-center">Status</th>
                        <th class="p-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $trx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-3 text-center"><?php echo e($index + 1); ?></td>
                        <td class="p-3"><?php echo e($trx->transaction_date); ?></td>
                        <td class="p-3"><?php echo e($trx->description); ?></td>
                        <td class="p-3"><?php echo e($trx->category->name ?? '-'); ?></td>
                        <td class="p-3 text-right font-semibold <?php echo e($trx->type == 'pemasukan' ? 'text-green-600' : 'text-red-600'); ?>">
                            Rp <?php echo e(number_format($trx->amount, 0, ',', '.')); ?>

                        </td>
                        <td class="p-3 text-center">
                            <span class="px-2 py-1 rounded-full text-xs <?php echo e($trx->type == 'pemasukan' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'); ?>">
                                <?php echo e($trx->type == 'pemasukan' ? 'Pemasukan' : 'Pengeluaran'); ?>

                            </span>
                        </td>
                        <td class="p-3 text-center">
                            <?php if($trx->status == 'pending'): ?>
                                <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs">Pending</span>
                            <?php elseif($trx->status == 'approved'): ?>
                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">Disetujui</span>
                            <?php else: ?>
                                <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">Ditolak</span>
                            <?php endif; ?>
                        </td>
                        <td class="p-3 text-center">
                            <a href="<?php echo e(route('admin.transactions.edit', $trx)); ?>" class="text-blue-600 hover:text-blue-800 mx-1">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="<?php echo e(route('admin.transactions.destroy', $trx)); ?>" method="POST" class="inline">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="text-red-600 hover:text-red-800 mx-1" onclick="return confirm('Yakin hapus?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="8" class="text-center p-8 text-gray-500">
                            <i class="fas fa-exchange-alt text-4xl mb-2 block"></i>
                            Belum ada transaksi
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <div class="mt-4">
            <?php echo e($transactions->links()); ?>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\LJ\kas-keuangan-app\resources\views\admin\transactions\index.blade.php ENDPATH**/ ?>