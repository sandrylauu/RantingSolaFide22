

<?php $__env->startSection('title', 'Ajukan Arsip - Admin'); ?>
<?php $__env->startSection('active_arsip_create', 'sidebar-active'); ?>

<?php $__env->startSection('content'); ?>
<div class="p-6">
    <div class="bg-white rounded-2xl shadow-lg p-6 max-w-3xl mx-auto">
        <div class="border-b border-gray-200 pb-4 mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Ajukan Arsip Baru</h1>
            <p class="text-gray-500 mt-1">Unggah file laporan keuangan (PDF, Excel, atau ZIP) untuk diajukan ke superadmin.</p>
        </div>

        <?php if(session('success')): ?>
            <div class="mb-4 rounded-xl bg-green-50 border border-green-200 p-4 text-green-700">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <?php if(session('warning')): ?>
            <div class="mb-4 rounded-xl bg-yellow-50 border border-yellow-200 p-4 text-yellow-700">
                <?php echo e(session('warning')); ?>

                <?php if(session('import_errors')): ?>
                    <ul class="mt-3 list-disc list-inside text-sm text-yellow-800">
                        <?php $__currentLoopData = session('import_errors'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
            <div class="mb-4 rounded-xl bg-red-50 border border-red-200 p-4 text-red-700">
                <ul class="list-disc list-inside">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="mb-6 flex flex-col sm:flex-row justify-between gap-4 items-start sm:items-center">
            <div>
                <p class="text-sm text-gray-600">Setelah diunggah, verifikasi arsip di halaman Arsip agar superadmin dapat menyetujui.</p>
            </div>
        </div>

        <form method="POST" action="<?php echo e(route('admin.arsip.store')); ?>" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>

            <div>
                <label class="block text-gray-700 font-semibold mb-2">File Arsip</label>
                <input type="file" name="file" accept=".pdf,.xlsx,.xls,.zip" class="w-full border rounded-lg p-3" required>
                <p class="text-xs text-gray-500 mt-2">Format yang didukung: PDF, Excel (.xlsx/.xls), atau ZIP.</p>

            <div class="mt-4">
                <label class="block text-gray-700 font-semibold mb-2">Deskripsi (opsional)</label>
                <input type="text" name="description" value="<?php echo e(old('description')); ?>" class="w-full border rounded-lg p-3" maxlength="255">
            </div>

            <div class="mt-4">
                <label class="block text-gray-700 font-semibold mb-2">Tahun (opsional)</label>
                <input type="number" name="year" value="<?php echo e(old('year', date('Y'))); ?>" class="w-full border rounded-lg p-3" min="2000" max="2100">
            </div>

            <div class="mt-6 flex justify-end gap-3 pt-4 border-t border-gray-200">
                <a href="<?php echo e(route('admin.arsip')); ?>" class="px-6 py-2 bg-gray-400 text-white rounded-lg hover:bg-gray-500 transition">Batal</a>
                <button type="submit" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">Unggah Arsip</button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\LJ\kas-keuangan-app\resources\views/admin/arsip-create.blade.php ENDPATH**/ ?>