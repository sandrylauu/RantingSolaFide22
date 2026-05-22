

<?php $__env->startSection('title', 'Tambah Transaksi - Admin'); ?>
<?php $__env->startSection('active_transactions', 'sidebar-active'); ?>

<?php $__env->startSection('content'); ?>
<div class="p-6">
    <div class="bg-white rounded-2xl shadow-lg p-6 max-w-2xl mx-auto">
        <div class="border-b border-gray-200 pb-4 mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Tambah Transaksi Baru</h1>
            <p class="text-gray-500 mt-1">Isi form berikut untuk mencatat transaksi</p>
        </div>
        
        <form method="POST" action="<?php echo e(route('admin.transactions.store')); ?>">
            <?php echo csrf_field(); ?>
            
            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Tipe Transaksi</label>
                <select name="type" id="transactionType" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    <option value="pemasukan">Pemasukan</option>
                    <option value="pengeluaran">Pengeluaran</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Kategori</label>
                <select name="category_id" id="categorySelect" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    <option value="">Pilih Kategori</option>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($cat->id); ?>" data-type="<?php echo e($cat->transaction_type ?? ''); ?>" <?php echo e(old('category_id') == $cat->id ? 'selected' : ''); ?>>
                            [<?php echo e($cat->budget_item_code ?? '?'); ?>] <?php echo e($cat->name); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <?php $__errorArgs = ['category_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-red-600 text-sm mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                <p class="text-xs text-gray-500 mt-1">Kategori mengikuti pos anggaran. <a href="<?php echo e(route('admin.categories.index')); ?>" class="text-blue-600">Kelola kategori</a></p>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Deskripsi</label>
                <textarea name="description" rows="3" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required placeholder="Masukkan deskripsi transaksi"><?php echo e(old('description')); ?></textarea>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Jumlah (Rp)</label>
                <input type="number" name="amount" value="<?php echo e(old('amount')); ?>" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required placeholder="0" min="1000">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Tanggal Transaksi</label>
                <input type="date" name="transaction_date" value="<?php echo e(old('transaction_date', date('Y-m-d'))); ?>" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>

            <div class="flex justify-end space-x-3 pt-4 border-t">
                <a href="<?php echo e(route('admin.transactions.index')); ?>" class="px-6 py-2 bg-gray-400 text-white rounded-lg hover:bg-gray-500 transition">Batal</a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('transactionType').addEventListener('change', filterCategories);
filterCategories();

function filterCategories() {
    const type = document.getElementById('transactionType').value;
    const select = document.getElementById('categorySelect');
    Array.from(select.options).forEach((opt, i) => {
        if (i === 0) return;
        const catType = opt.dataset.type;
        opt.hidden = catType && catType !== type;
        if (opt.hidden && opt.selected) opt.selected = false;
    });
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\LJ\kas-keuangan-app\resources\views/admin/transactions/create.blade.php ENDPATH**/ ?>