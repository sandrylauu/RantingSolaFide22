<?php $__env->startSection('title', 'Input Anggaran - Admin'); ?>
<?php $__env->startSection('active_budget_input', 'sidebar-active'); ?>

<?php $__env->startSection('content'); ?>
<div class="p-6">
    <div class="bg-white rounded-2xl shadow-lg p-6 max-w-6xl mx-auto">
        <!-- Header -->
        <div class="border-b border-gray-200 pb-4 mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Input Anggaran</h1>
            <p class="text-gray-500 mt-1">Isi target anggaran untuk setiap pos anggaran</p>
        </div>

        <?php if(session('success')): ?>
            <div class="mb-4 rounded-xl bg-green-50 border border-green-200 p-4 text-green-700"><?php echo e(session('success')); ?></div>
        <?php endif; ?>

        <!-- Year Selector -->
        <div class="mb-6 flex items-center gap-3">
            <form method="GET" action="<?php echo e(route('admin.budget.input')); ?>" class="flex items-center gap-2">
                <label class="text-sm font-semibold text-gray-600">Tahun:</label>
                <select name="year" onchange="this.form.submit()" class="border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <?php $__currentLoopData = $availableYears; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $y): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($y); ?>" <?php echo e($y == $year ? 'selected' : ''); ?>>Tahun <?php echo e($y); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </form>
        </div>

        <!-- Info -->
        <div class="mb-6 bg-blue-50 border border-blue-200 rounded-xl px-4 py-3 text-sm text-blue-800">
            <i class="fas fa-info-circle mr-1"></i>
            Isi target anggaran untuk setiap pos. Data ini akan digunakan untuk membandingkan dengan realisasi di dashboard Budget vs Actual.
        </div>

        <!-- Budget Input Form -->
        <form method="POST" action="<?php echo e(route('admin.budget.input.update')); ?>">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="year" value="<?php echo e($year); ?>">

            <!-- Pemasukan Section -->
            <div class="mb-8">
                <h3 class="text-lg font-bold text-green-700 mb-4 pb-2 border-b-2 border-green-200">
                    <i class="fas fa-arrow-up mr-2"></i>PENDAPATAN
                </h3>
                <div class="space-y-3">
                    <?php $__currentLoopData = $budgetItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if($item['category']->transaction_type === 'pemasukan'): ?>
                        <div class="flex items-center gap-4 bg-gray-50 rounded-lg p-3">
                            <div class="w-24 flex-shrink-0">
                                <span class="font-mono text-sm font-semibold text-indigo-700"><?php echo e($item['category']->budget_item_code); ?></span>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-800"><?php echo e($item['category']->name); ?></p>
                            </div>
                            <div class="w-48">
                                <div class="relative">
                                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm">Rp</span>
                                    <input type="number" 
                                           name="budgets[<?php echo e($item['category']->budget_item_code); ?>]" 
                                           value="<?php echo e($item['budget_item']->budgeted); ?>" 
                                           min="0" 
                                           step="1000"
                                           class="w-full border border-gray-300 rounded-lg pl-10 pr-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                                           placeholder="0">
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            <!-- Pengeluaran Section -->
            <div class="mb-8">
                <h3 class="text-lg font-bold text-red-700 mb-4 pb-2 border-b-2 border-red-200">
                    <i class="fas fa-arrow-down mr-2"></i>PENGELUARAN
                </h3>
                <div class="space-y-3">
                    <?php $__currentLoopData = $budgetItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if($item['category']->transaction_type === 'pengeluaran'): ?>
                        <div class="flex items-center gap-4 bg-gray-50 rounded-lg p-3">
                            <div class="w-24 flex-shrink-0">
                                <span class="font-mono text-sm font-semibold text-indigo-700"><?php echo e($item['category']->budget_item_code); ?></span>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-800"><?php echo e($item['category']->name); ?></p>
                            </div>
                            <div class="w-48">
                                <div class="relative">
                                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm">Rp</span>
                                    <input type="number" 
                                           name="budgets[<?php echo e($item['category']->budget_item_code); ?>]" 
                                           value="<?php echo e($item['budget_item']->budgeted); ?>" 
                                           min="0" 
                                           step="1000"
                                           class="w-full border border-gray-300 rounded-lg pl-10 pr-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                                           placeholder="0">
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="px-6 py-2 bg-gray-400 text-white rounded-lg hover:bg-gray-500 transition">Batal</a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-semibold">
                    <i class="fas fa-save mr-2"></i>Simpan Anggaran
                </button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\LJ\kas-keuangan-app\resources\views/admin/budget/input.blade.php ENDPATH**/ ?>